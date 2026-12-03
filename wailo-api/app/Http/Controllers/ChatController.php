<?php

namespace App\Http\Controllers;

use App\Exceptions\ChatException;
use App\Http\Requests\SendMessageRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\GeminiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function __construct(private GeminiChatService $gemini)
    {
    }

    /** GET /api/chat/conversations: the signed-in user's chats, newest first. */
    public function index(Request $request)
    {
        return ChatConversation::query()
            ->where('user_id', $request->user()->id)
            ->with('latestMessage')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->through(fn (ChatConversation $c) => [
                'id' => $c->id,
                'title' => $c->title,
                'preview' => Str::limit($c->latestMessage?->content ?? '', 90),
                'last_message_at' => $c->last_message_at,
            ]);
    }

    /** GET /api/chat/conversations/{id}: the most recent 200 messages, oldest first. */
    public function show(ChatConversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $messages = $conversation->messages()->latest('id')->limit(200)->get()->reverse()->values();

        return response()->json([
            'conversation' => $this->conversationData($conversation),
            'messages' => $messages->map(fn (ChatMessage $m) => $this->messageData($m))->all(),
        ]);
    }

    /** POST /api/chat/conversations  { message }: starts a chat with its first message. */
    public function store(SendMessageRequest $request): JsonResponse
    {
        return $this->exchange($request->user(), null, $request->validated('message'), 201);
    }

    /** POST /api/chat/conversations/{id}/messages  { message } */
    public function send(SendMessageRequest $request, ChatConversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        return $this->exchange($request->user(), $conversation, $request->validated('message'));
    }

    /** DELETE /api/chat/conversations/{id}: removes the chat and all its messages. */
    public function destroy(ChatConversation $conversation): Response
    {
        Gate::authorize('delete', $conversation);

        $conversation->delete();

        return response()->noContent();
    }

    /**
     * Ask Gemini first; save both messages together only if it answers.
     * On any failure nothing is saved, so the app can keep the text and offer a retry.
     */
    private function exchange(User $user, ?ChatConversation $conversation, string $text, int $status = 200): JsonResponse
    {
        $this->guardLimits($user);

        $history = $conversation
            ? $conversation->messages()
                ->latest('id')
                ->limit(config('chat.history_messages'))
                ->get(['role', 'content'])
                ->reverse()
                ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
                ->values()
                ->all()
            : [];

        $reply = $this->gemini->reply($history, $text);

        [$conversation, $saved] = DB::transaction(function () use ($user, $conversation, $text, $reply) {
            $conversation ??= ChatConversation::create([
                'user_id' => $user->id,
                'title' => Str::limit(Str::squish($text), 40, '…'),
            ]);

            $userMessage = $conversation->messages()->create(['role' => 'user', 'content' => $text]);
            $assistantMessage = $conversation->messages()->create(['role' => 'assistant', 'content' => $reply]);
            $conversation->forceFill(['last_message_at' => now()])->save();

            return [$conversation, [$userMessage, $assistantMessage]];
        });

        return response()->json([
            'conversation' => $this->conversationData($conversation),
            'messages' => array_map(fn (ChatMessage $m) => $this->messageData($m), $saved),
        ], $status);
    }

    /** Daily caps: one per user, and one for everyone (the free quota is shared). */
    private function guardLimits(User $user): void
    {
        $today = ChatMessage::query()
            ->where('role', 'user')
            ->where('created_at', '>=', now()->startOfDay());

        if ((clone $today)->count() >= config('chat.global_daily')) {
            throw ChatException::busy();
        }

        $mine = (clone $today)->whereHas('conversation', fn ($q) => $q->where('user_id', $user->id))->count();
        if ($mine >= config('chat.per_user_daily')) {
            throw ChatException::dailyLimit();
        }
    }

    private function conversationData(ChatConversation $c): array
    {
        return ['id' => $c->id, 'title' => $c->title, 'last_message_at' => $c->last_message_at];
    }

    private function messageData(ChatMessage $m): array
    {
        return ['id' => $m->id, 'role' => $m->role, 'content' => $m->content, 'created_at' => $m->created_at];
    }
}
