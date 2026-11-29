<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WaitingItem;

class WaitingItemPolicy
{
    public function view(User $user, WaitingItem $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function update(User $user, WaitingItem $item): bool
    {
        return $user->id === $item->user_id;
    }

    public function delete(User $user, WaitingItem $item): bool
    {
        return $user->id === $item->user_id;
    }
}
