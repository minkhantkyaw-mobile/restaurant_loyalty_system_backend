<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\PointTransaction;
use App\Models\Redemption;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $membersCount = User::query()->where('role', 'customer')->count();
        $pointsIssued = (int) PointTransaction::query()->where('type', 'earn')->sum('points');
        $pointsRedeemed = (int) PointTransaction::query()->where('type', 'redeem')->sum('points');
        $pendingRedemptions = Redemption::query()->where('status', 'pending')->count();

        $topItems = MenuItem::query()
            ->where('is_top_sale', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit(5)
            ->get(['id', 'name', 'price', 'image']);

        $recentTransactions = PointTransaction::query()
            ->with(['user:id,name,member_code', 'staff:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'members' => $membersCount,
                'points_issued' => $pointsIssued,
                'points_redeemed' => $pointsRedeemed,
                'pending_redemptions' => $pendingRedemptions,
            ],
            'topItems' => $topItems,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
