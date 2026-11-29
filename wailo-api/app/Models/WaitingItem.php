<?php

namespace App\Models;

use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class WaitingItem extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description',
        'submitted_at', 'expected_date', 'status',
    ];

    protected $appends = ['date_state', 'days_left', 'days_waiting'];

    protected function casts(): array
    {
        return [
            'status' => ItemStatus::class,
            'submitted_at' => 'date:Y-m-d',
            'expected_date' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(StatusHistory::class);
    }

    /* ---------- Scopes ---------- */

    public function scopeForUser(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', array_map(fn ($s) => $s->value, ItemStatus::open()));
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->whereIn('status', [ItemStatus::Completed->value, ItemStatus::Cancelled->value]);
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->open()->whereDate('expected_date', '<', today());
    }

    public function scopeArrivingSoon(Builder $query, int $days): Builder
    {
        return $query->open()->whereBetween('expected_date', [today(), today()->addDays($days)]);
    }

    /* ---------- Computed values (no database columns) ---------- */

    /** One of: upcoming, due_today, overdue. Null once the item is closed. */
    public function getDateStateAttribute(): ?string
    {
        if ($this->status === null || $this->status->isClosed() || $this->expected_date === null) {
            return null;
        }

        return match (true) {
            $this->expected_date->isBefore(today()) => 'overdue',
            $this->expected_date->isSameDay(today()) => 'due_today',
            default => 'upcoming',
        };
    }

    /** Days until the expected date. Negative when overdue. Null once closed. */
    public function getDaysLeftAttribute(): ?int
    {
        if ($this->status === null || $this->status->isClosed() || $this->expected_date === null) {
            return null;
        }

        return (int) today()->diffInDays($this->expected_date, false);
    }

    /** Days from the submitted date until today, or until it was closed. */
    public function getDaysWaitingAttribute(): ?int
    {
        if ($this->submitted_at === null) {
            return null;
        }

        $end = ($this->status !== null && $this->status->isClosed() && $this->updated_at)
            ? $this->updated_at->copy()
            : now();

        return max(0, (int) $this->submitted_at->copy()->startOfDay()->diffInDays($end->startOfDay()));
    }

    /* ---------- Writes that must also log history ---------- */

    /** Create an item as Pending and write its initial history row in one transaction. */
    public static function createWithHistory(User $user, array $data): static
    {
        return DB::transaction(function () use ($user, $data) {
            $item = $user->waitingItems()->create([
                ...$data,
                'status' => ItemStatus::Pending->value,
            ]);

            $item->histories()->create([
                'old_status' => null,
                'new_status' => ItemStatus::Pending,
                'notes' => null,
                'changed_at' => now(),
            ]);

            return $item;
        });
    }

    /** Change status and record the change atomically. */
    public function changeStatus(ItemStatus $new, ?string $notes = null): void
    {
        if ($this->status === $new) {
            return;
        }

        DB::transaction(function () use ($new, $notes) {
            $old = $this->status;

            $this->update(['status' => $new]);

            $this->histories()->create([
                'old_status' => $old,
                'new_status' => $new,
                'notes' => $notes,
                'changed_at' => now(),
            ]);
        });
    }
}
