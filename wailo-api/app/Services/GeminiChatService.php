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
            // Google's own error text and typed details name the real cause.
            // Only whitelisted fields are logged: never the key, request headers or chat text.
            $error = $response->json('error');

            Log::error('Gemini request failed.', [
                'http_status' => $response->status(),
                'error_status' => data_get($error, 'status'),
                'error_message' => $this->safeText(data_get($error, 'message')),
                'error_details' => $this->safeDetails(data_get($error, 'details')),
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

    /** Shorten a string from Google's error and strip anything that looks like an API key. */
    private function safeText(mixed $value, int $limit = 500): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        $key = (string) config('chat.gemini.key');

        if ($key !== '') {
            $value = str_replace($key, '[redacted]', $value);
        }

        $value = (string) preg_replace('/AIza[0-9A-Za-z_\-]{20,}/', '[redacted]', $value);

        return mb_strimwidth($value, 0, $limit, '…');
    }
    /**
     * Keep only the useful parts of error.details.
     *
     * @return array<int, array<string, mixed>>
     */
    private function safeDetails(mixed $details): array
    {
        if (! is_array($details)) {
            return [];
        }

        $pick = function (array $row, array $keys): array {
            $picked = [];

            foreach ($keys as $key) {
                $text = $this->safeText($row[$key] ?? null, 300);

                if ($text !== null) {
                    $picked[$key] = $text;
                }
            }

            return $picked;
        };

        $lists = [
            'violations' => ['type', 'subject', 'description', 'quotaMetric', 'quotaId'],
            'fieldViolations' => ['field', 'description'],
            'links' => ['description', 'url'],
        ];

        $out = [];

        foreach (array_slice($details, 0, 5) as $detail) {
            if (! is_array($detail)) {
                continue;
            }

            $type = (string) ($detail['@type'] ?? '');

            $entry = [
                'type' => $type === ''
                    ? null
                    : (str_contains($type, '.') ? substr(strrchr($type, '.'), 1) : $type),
            ] + $pick($detail, ['reason', 'domain']);

            if (is_array($detail['metadata'] ?? null)) {
                $metaKeys = array_filter(
                    array_keys($detail['metadata']),
                    fn ($k) => is_string($k) && preg_match(
                        '/^(service|consumer|container_?info|location|region|model|.*quota.*|.*limit.*)$/i',
                        $k
                    ),
                );

                $entry['metadata'] = $pick(
                    $detail['metadata'],
                    array_slice(array_values($metaKeys), 0, 10)
                );
            }

            foreach ($lists as $listKey => $keys) {
                foreach (array_slice((array) ($detail[$listKey] ?? []), 0, 5) as $row) {
                    if (is_array($row)) {
                        $entry[$listKey][] = $pick($row, $keys);
                    }
                }
            }

            $out[] = array_filter(
                $entry,
                fn ($value) => $value !== null && $value !== []
            );
        }

        return $out;
    }
}
