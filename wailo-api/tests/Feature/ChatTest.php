<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['chat.gemini.key' => 'test-key']);
    }

    private function fakeGemini(string $text = 'Hi, I am Wailo 🐢'): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $text]]], 'finishReason' => 'STOP']],
            ]),
        ]);
    }

    public function test_guests_cannot_use_chat(): void
    {
        $this->getJson('/api/chat/conversations')->assertUnauthorized();
        $this->postJson('/api/chat/conversations', ['message' => 'hi'])->assertUnauthorized();
    }

    public function test_user_can_start_a_conversation_and_gemini_gets_only_the_chat_text(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/chat/conversations', ['message' => 'I am nervous about my results'])
            ->assertCreated()
            ->assertJsonPath('messages.0.role', 'user')
            ->assertJsonPath('messages.1.role', 'assistant');

        $this->assertDatabaseCount('chat_messages', 2);
        $this->assertDatabaseHas('chat_conversations', ['user_id' => $user->id]);

        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-key')
            && str_contains(json_encode($request->data()), 'nervous about my results')
            && ! str_contains(json_encode($request->data()), $user->email)
            && ! str_contains(json_encode($request->data()), $user->name));
    }

    public function test_follow_up_messages_include_earlier_history(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $id = $this->actingAs($user, 'sanctum')
            ->postJson('/api/chat/conversations', ['message' => 'first'])
            ->json('conversation.id');

        $this->postJson("/api/chat/conversations/{$id}/messages", ['message' => 'second'])->assertOk();

        Http::assertSent(fn ($request) => count($request->data()['contents']) === 3);
        $this->assertDatabaseCount('chat_messages', 4);
    }

    public function test_users_cannot_touch_each_others_conversations(): void
    {
        $this->fakeGemini();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $conversation = ChatConversation::create(['user_id' => $owner->id, 'title' => 'Private']);

        $this->actingAs($other, 'sanctum');
        $this->getJson("/api/chat/conversations/{$conversation->id}")->assertForbidden();
        $this->postJson("/api/chat/conversations/{$conversation->id}/messages", ['message' => 'hi'])->assertForbidden();
        $this->deleteJson("/api/chat/conversations/{$conversation->id}")->assertForbidden();
        $this->getJson('/api/chat/conversations')->assertOk()->assertJsonCount(0, 'data');

        $this->assertDatabaseHas('chat_conversations', ['id' => $conversation->id]);
    }

    public function test_owner_can_delete_a_conversation_with_its_messages(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $id = $this->actingAs($user, 'sanctum')
            ->postJson('/api/chat/conversations', ['message' => 'hello'])
            ->json('conversation.id');

        $this->deleteJson("/api/chat/conversations/{$id}")->assertNoContent();

        $this->assertDatabaseCount('chat_conversations', 0);
        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_gemini_rate_limit_saves_nothing_and_returns_a_friendly_error(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => ['status' => 'RESOURCE_EXHAUSTED']], 429)]);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/chat/conversations', ['message' => 'hello'])
            ->assertStatus(429)
            ->assertJsonPath('code', 'rate_limited');

        $this->assertDatabaseCount('chat_conversations', 0);
        $this->assertDatabaseCount('chat_messages', 0);
    }

    public function test_gemini_outage_returns_unavailable(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([], 500)]);
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/chat/conversations', ['message' => 'hello'])
            ->assertStatus(503)
            ->assertJsonPath('code', 'unavailable');
    }

    public function test_messages_are_validated(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $this->postJson('/api/chat/conversations', [])->assertUnprocessable();
        $this->postJson('/api/chat/conversations', ['message' => str_repeat('a', 1001)])->assertUnprocessable();
    }

    public function test_daily_limit_per_user_is_enforced(): void
    {
        $this->fakeGemini();
        config(['chat.per_user_daily' => 1]);
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $this->postJson('/api/chat/conversations', ['message' => 'one'])->assertCreated();
        $this->postJson('/api/chat/conversations', ['message' => 'two'])
            ->assertStatus(429)
            ->assertJsonPath('code', 'daily_limit');
    }
}
