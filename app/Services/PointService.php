<?php

namespace App\Services;

use App\Models\PointSetting;
use App\Models\PointTransaction;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PointService
{
    public function awardFromBill(User $member, float $billAmount, User $staff, ?string $note = null): PointTransaction
    {
        if (! $member->isCustomer()) {
            throw new InvalidArgumentException('Points can only be awarded to customers.');
        }

        if ($billAmount <= 0) {
            throw new InvalidArgumentException('Bill amount must be greater than zero.');
        }

        $points = PointSetting::calculatePoints($billAmount);

        if ($points <= 0) {
            throw new InvalidArgumentException('Calculated points must be greater than zero.');
        }

        return DB::transaction(function () use ($member, $billAmount, $staff, $note, $points) {
            $member->increment('points_balance', $points);

            return PointTransaction::create([
                'user_id' => $member->id,
                'type' => 'earn',
                'points' => $points,
                'bill_amount' => $billAmount,
                'staff_id' => $staff->id,
                'note' => $note,
            ]);
        });
    }

    public function redeemReward(User $member, Reward $reward): Redemption
    {
        if (! $member->isCustomer()) {
            throw new InvalidArgumentException('Only customers can redeem rewards.');
        }

        if (! $reward->is_active) {
            throw new InvalidArgumentException('Reward is not available.');
        }

        if (! $reward->hasStock()) {
            throw new InvalidArgumentException('Reward is out of stock.');
        }

        if ($member->points_balance < $reward->points_cost) {
            throw new InvalidArgumentException('Insufficient points balance.');
        }

        return DB::transaction(function () use ($member, $reward) {
            $lockedMember = User::query()->whereKey($member->id)->lockForUpdate()->firstOrFail();
            $lockedReward = Reward::query()->whereKey($reward->id)->lockForUpdate()->firstOrFail();

            if ($lockedMember->points_balance < $lockedReward->points_cost) {
                throw new InvalidArgumentException('Insufficient points balance.');
            }

            if (! $lockedReward->is_active || ! $lockedReward->hasStock()) {
                throw new InvalidArgumentException('Reward is not available.');
            }

            $lockedMember->decrement('points_balance', $lockedReward->points_cost);

            if ($lockedReward->stock > 0) {
                $lockedReward->decrement('stock');
            }

            PointTransaction::create([
                'user_id' => $lockedMember->id,
                'type' => 'redeem',
                'points' => $lockedReward->points_cost,
                'reward_id' => $lockedReward->id,
                'note' => 'Redeemed: '.$lockedReward->title,
            ]);

            return Redemption::create([
                'user_id' => $lockedMember->id,
                'reward_id' => $lockedReward->id,
                'points_spent' => $lockedReward->points_cost,
                'status' => 'pending',
            ]);
        });
    }

    public function fulfillRedemption(Redemption $redemption, User $staff): Redemption
    {
        if ($redemption->status !== 'pending') {
            throw new InvalidArgumentException('Only pending redemptions can be fulfilled.');
        }

        $redemption->update([
            'status' => 'fulfilled',
            'staff_id' => $staff->id,
        ]);

        return $redemption->fresh(['user', 'reward', 'staff']);
    }
}
