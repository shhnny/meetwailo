<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Models\WaitingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $days = $user->settings?->reminder_days_before ?? 3;

        $counts = DB::table('waiting_items')
            ->where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $byStatus = [];
        foreach (ItemStatus::values() as $status) {
            $byStatus[$status] = (int) ($counts[$status] ?? 0);
        }

        $total = array_sum($byStatus);
        $open = $byStatus['pending'] + $byStatus['processing'] + $byStatus['delayed'];
        $overdue = WaitingItem::forUser($user)->overdue()->count();

        $mascot = match (true) {
            $total === 0 => 'empty',
            $overdue > 0 => 'overdue',
            $open === 0 => 'all_caught_up',
            default => 'waiting',
        };

        return response()->json([
            'counts' => [
                'total' => $total,
                'open' => $open,
                'overdue' => $overdue,
                'completed' => $byStatus['completed'],
                'cancelled' => $byStatus['cancelled'],
            ],
            'by_status' => $byStatus,
            'mascot_state' => $mascot,
            'reminder_days_before' => $days,
            'arriving_soon' => WaitingItem::forUser($user)->arrivingSoon($days)
                ->with('category')->orderBy('expected_date')->limit(10)->get(),
            'recently_updated' => WaitingItem::forUser($user)
                ->with('category')->orderByDesc('updated_at')->limit(5)->get(),
        ]);
    }
}
