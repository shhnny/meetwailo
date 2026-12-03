<?php

namespace App\Services;

use App\Exceptions\ChatException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiChatService
{
    /**
     * Ask Gemini for Wailo's next reply.
     *
     * Only the chat text and the persona prompt are sent. No name, email or user id.
     *
     * @param  array<int, array{role: string, content: string}>  $history  oldest first; roles "user" | "assistant"
     */
    public function reply(array $history, string $message): string
    {
        $key = config('chat.gemini.key');
        if (! $key) {
            Log::error('Gemini API key is not configured (GEMINI_API_KEY).');
            throw ChatException::unavailable();
        }

        $contents = [];
        foreach ($history as $item) {
            $contents[] = [
                'role' => $item['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $item['content']]],
            ];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $url = rtrim(config('chat.gemini.base_url'), '/') . '/models/' . config('chat.gemini.model') . ':generateContent';

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $key])
                ->acceptJson()
                ->asJson()
                ->connectTimeout(config('chat.gemini.connect_timeout'))
                ->timeout(config('chat.gemini.timeout'))
                ->post($url, [
                    'system_instruction' => ['parts' => [['text' => WailoPersona::prompt()]]],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => config('chat.gemini.temperature'),
                        'maxOutputTokens' => config('chat.gemini.max_output_tokens'),
                    ],
                ]);
        } catch (ConnectionException $e) {
            // The curl message names the URL and the problem (never the key or the chat text).
            Log::warning('Gemini connection failed: ' . $e->getMessage());

            throw str_contains($e->getMessage(), 'timed out') || str_contains($e->getMessage(), 'cURL error 28')
                ? ChatException::timeout()
                : ChatException::unavailable();
        }

        if ($response->status() === 429) {
            throw ChatException::rateLimited();
        }

        if ($response->failed()) {
            // Log the status only, never the conversation text.
            Log::error('Gemini request failed.', [
                'http_status' => $response->status(),
                'error_status' => data_get($response->json(), 'error.status'),
            ]);
            throw ChatException::unavailable();
        }

        $json = $response->json();

        if (data_get($json, 'promptFeedback.blockReason') || data_get($json, 'candidates.0.finishReason') === 'SAFETY') {
            throw ChatException::blocked();
        }

        $text = collect(data_get($json, 'candidates.0.content.parts', []))
            ->reject(fn($part) => ! empty($part['thought']))
            ->pluck('text')
            ->filter()
            ->implode('');
        $text = trim($text);

        if ($text === '') {
            Log::warning('Gemini returned no text.', ['finish_reason' => data_get($json, 'candidates.0.finishReason')]);
            throw ChatException::unavailable();
        }

        return $text;
    }
}
