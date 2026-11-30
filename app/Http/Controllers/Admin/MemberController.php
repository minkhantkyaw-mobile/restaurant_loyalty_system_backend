<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointSetting;
use App\Models\User;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();

        $members = User::query()
            ->where('role', 'customer')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('member_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Members/Index', [
            'members' => $members,
            'filters' => ['search' => $search],
            'pointsPerCurrency' => PointSetting::pointsPerCurrency(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
        ]);

        User::query()->create([
            ...$data,
            'role' => 'customer',
            'member_code' => User::generateMemberCode(),
            'points_balance' => 0,
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Member created.');
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_unless($member->isCustomer(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($member->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member->id)],
        ]);

        $member->update($data);

        return back()->with('success', 'Member updated.');
    }

    public function awardPoints(Request $request, User $member, PointService $pointService): RedirectResponse
    {
        abort_unless($member->isCustomer(), 404);

        $data = $request->validate([
            'bill_amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $transaction = $pointService->awardFromBill(
                $member,
                (float) $data['bill_amount'],
                $request->user(),
                $data['note'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['bill_amount' => $e->getMessage()]);
        }

        return back()->with('success', "Awarded {$transaction->points} points.");
    }
}
