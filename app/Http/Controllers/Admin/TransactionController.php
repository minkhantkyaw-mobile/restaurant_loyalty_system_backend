<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointTransaction;
use App\Models\Redemption;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    public function index(Request $request): Response
    {
        $transactions = PointTransaction::query()
            ->with(['user:id,name,member_code', 'staff:id,name', 'reward:id,title'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $redemptions = Redemption::query()
            ->with(['user:id,name,member_code', 'reward:id,title', 'staff:id,name'])
            ->latest()
            ->paginate(20, ['*'], 'redemptions_page')
            ->withQueryString();

        return Inertia::render('Admin/Transactions/Index', [
            'transactions' => $transactions,
            'redemptions' => $redemptions,
            'filters' => ['type' => $request->string('type')->toString()],
        ]);
    }

    public function fulfill(Request $request, Redemption $redemption, PointService $pointService): RedirectResponse
    {
        try {
            $pointService->fulfillRedemption($redemption, $request->user());
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['redemption' => $e->getMessage()]);
        }

        return back()->with('success', 'Redemption marked as fulfilled.');
    }
}
