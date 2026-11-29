<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Requests\UpdateStatusRequest;
use App\Models\WaitingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class StatusController extends Controller
{
    /** POST /api/waiting-items/{id}/status  { status, notes? } */
    public function update(UpdateStatusRequest $request, WaitingItem $waitingItem): JsonResponse
    {
        Gate::authorize('update', $waitingItem);

        $new = ItemStatus::from($request->validated('status'));

        if ($waitingItem->status === $new) {
            throw ValidationException::withMessages([
                'status' => ["This item is already {$new->value}."],
            ]);
        }

        $waitingItem->changeStatus($new, $request->validated('notes'));

        return response()->json($waitingItem->load([
            'category',
            'histories' => fn ($q) => $q->orderByDesc('changed_at')->orderByDesc('id'),
        ]));
    }
}
