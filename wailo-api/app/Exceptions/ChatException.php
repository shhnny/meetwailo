<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

/** An expected chat failure. Rendered as JSON { message, code } and not logged as a crash. */
class ChatException extends RuntimeException
{
    public function __construct(public readonly string $errorCode, string $message, public readonly int $status)
    {
        parent::__construct($message);
    }

    public static function rateLimited(): self
    {
        return new self('rate_limited', 'Wailo is getting a lot of messages right now. Give it a minute and try again.', 429);
    }

    public static function unavailable(): self
    {
        return new self('unavailable', "Wailo can't reach its thinking cap right now. Please try again in a bit.", 503);
    }

    public static function timeout(): self
    {
        return new self('timeout', 'That took too long. Please try again.', 504);
    }

    public static function blocked(): self
    {
        return new self('blocked', "Wailo can't help with that one. Try asking in a different way.", 422);
    }

    public static function dailyLimit(): self
    {
        return new self('daily_limit', "You've reached today's chat limit. Wailo will be ready again tomorrow.", 429);
    }

    public static function busy(): self
    {
        return new self('busy', 'Wailo is resting for today. Please try again tomorrow.', 503);
    }

    public function report(): bool
    {
        return true; // expected failure: skip the default error log
    }

    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage(), 'code' => $this->errorCode], $this->status);
    }
}
