<?php

namespace App\Models;

use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['waiting_item_id', 'old_status', 'new_status', 'notes', 'changed_at'];

    protected function casts(): array
    {
        return [
            'old_status' => ItemStatus::class,
            'new_status' => ItemStatus::class,
            'changed_at' => 'datetime',
        ];
    }

    public function waitingItem(): BelongsTo
    {
        return $this->belongsTo(WaitingItem::class);
    }
}
