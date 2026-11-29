<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Requests\StoreWaitingItemRequest;
use App\Http\Requests\UpdateWaitingItemRequest;
use App\Models\WaitingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class WaitingItemController extends Controller
{
    /**
     * GET /api/waiting-items
     * view=open (default): pending, processing, delayed. view=history: completed, cancelled.
     * Optional: search, category_id, status, overdue=1
     */
    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', Rule::enum(ItemStatus::class)],
            'view' => ['nullable', 'in:open,history'],
            'overdue' => ['nullable', 'boolean'],
        ]);

        $history = ($data['view'] ?? 'open') === 'history';

        return WaitingItem::forUser($request->user())
            ->with('category')
            ->when(
                $history,
                fn ($q) => $q->closed()->orderByDesc('updated_at'),
                fn ($q) => $q->open()->orderBy('expected_date'),
            )
            ->orderBy('id')
            ->when($data['search'] ?? null, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($data['category_id'] ?? null, fn ($q, $c) => $q->where('category_id', $c))
            ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($request->boolean('overdue'), fn ($q) => $q->overdue())
            ->paginate(15)
            ->withQueryString();
    }

    public function store(StoreWaitingItemRequest $request): JsonResponse
    {
        $item = WaitingItem::createWithHistory($request->user(), $request->validated());

        return response()->json($this->details($item), 201);
    }

    public function show(WaitingItem $waitingItem): JsonResponse
    {
        Gate::authorize('view', $waitingItem);

        return response()->json($this->details($waitingItem));
    }

    public function update(UpdateWaitingItemRequest $request, WaitingItem $waitingItem): JsonResponse
    {
        Gate::authorize('update', $waitingItem);

        $waitingItem->update($request->validated());

        return response()->json($this->details($waitingItem));
    }

    public function destroy(WaitingItem $waitingItem): Response
    {
        Gate::authorize('delete', $waitingItem);

        $waitingItem->delete();

        return response()->noContent();
    }

    private function details(WaitingItem $item): WaitingItem
    {
        return $item->load([
            'category',
            'histories' => fn ($q) => $q->orderByDesc('changed_at')->orderByDesc('id'),
        ]);
    }
}
