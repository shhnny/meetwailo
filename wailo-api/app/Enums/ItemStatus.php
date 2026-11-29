<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
    case Delayed = 'delayed';
    case Cancelled = 'cancelled';

    public function isClosed(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled], true);
    }

    /** @return array<int, self> */
    public static function open(): array
    {
        return [self::Pending, self::Processing, self::Delayed];
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
