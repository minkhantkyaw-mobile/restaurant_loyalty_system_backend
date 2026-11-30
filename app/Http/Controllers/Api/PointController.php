<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PointTransaction;
use App\Models\Redemption;
use App\Models\Reward;
use App\Services\PointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PointController extends Controller
{
    public function balance(Request $request): JsonResponse
    {
        return response()->json([
            'points_balance' => $request->user()->points_balance,
            'member_code' => $request->user()->member_code,
        ]);
    }

    public function earned(Request $request): JsonResponse
    {
        $transactions = PointTransaction::query()
            ->where('user_id', $request->user()->id)
            ->where('type', 'earn')
            ->latest()
            ->paginate(20);

        return response()->json($transactions);
    }

    public function redeemed(Request $request): JsonResponse
    {
        $redemptions = Redemption::query()
            ->with('reward:id,title,image,points_cost')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20)
            ->through(function (Redemption $redemption) {
                return [
                    'id' => $redemption->id,
                    'points_spent' => $redemption->points_spent,
                    'status' => $redemption->status,
                    'created_at' => $redemption->created_at?->toIso8601String(),
                    'reward' => $redemption->reward ? [
                        'id' => $redemption->reward->id,
                        'title' => $redemption->reward->title,
                        'image' => $redemption->reward->image ? asset('storage/'.$redemption->reward->image) : null,
                        'points_cost' => $redemption->reward->points_cost,
                    ] : null,
                ];
            });

        return response()->json($redemptions);
    }

    public function rewards(): JsonResponse
    {
        $rewards = Reward::query()
            ->where('is_active', true)
            ->orderBy('points_cost')
            ->get()
            ->map(fn (Reward $reward) => [
                'id' => $reward->id,
                'title' => $reward->title,
                'description' => $reward->description,
                'image' => $reward->image ? asset('storage/'.$reward->image) : null,
                'points_cost' => $reward->points_cost,
                'stock' => $reward->stock,
                'has_stock' => $reward->hasStock(),
            ]);

        return response()->json(['rewards' => $rewards]);
    }

    public function redeem(Request $request, PointService $pointService): JsonResponse
    {
        $data = $request->validate([
            'reward_id' => ['required', 'exists:rewards,id'],
        ]);

        $reward = Reward::query()->findOrFail($data['reward_id']);

        try {
            $redemption = $pointService->redeemReward($request->user(), $reward);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $redemption->load('reward');

        return response()->json([
            'message' => 'Reward redeemed successfully.',
            'redemption' => [
                'id' => $redemption->id,
                'points_spent' => $redemption->points_spent,
                'status' => $redemption->status,
                'reward' => [
                    'id' => $redemption->reward->id,
                    'title' => $redemption->reward->title,
                    'image' => $redemption->reward->image ? asset('storage/'.$redemption->reward->image) : null,
                ],
            ],
            'points_balance' => $request->user()->fresh()->points_balance,
        ]);
    }
}
