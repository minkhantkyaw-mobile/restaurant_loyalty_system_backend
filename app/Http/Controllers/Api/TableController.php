<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Models\TableCheckin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $active = TableCheckin::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('checked_out_at')
            ->with('table')
            ->first();

        $tables = RestaurantTable::query()
            ->orderBy('name')
            ->get()
            ->map(fn (RestaurantTable $table) => [
                'id' => $table->id,
                'name' => $table->name,
                'capacity' => $table->capacity,
                'status' => $table->status,
            ]);

        return response()->json([
            'tables' => $tables,
            'active_checkin' => $active ? [
                'id' => $active->id,
                'table_id' => $active->restaurant_table_id,
                'table_name' => $active->table?->name,
                'checked_in_at' => $active->checked_in_at?->toIso8601String(),
            ] : null,
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        $data = $request->validate([
            'table_id' => ['required', 'exists:restaurant_tables,id'],
        ]);

        $user = $request->user();

        $result = DB::transaction(function () use ($user, $data) {
            $existing = TableCheckin::query()
                ->where('user_id', $user->id)
                ->whereNull('checked_out_at')
                ->first();

            if ($existing) {
                $existing->update(['checked_out_at' => now()]);
                $existing->table?->update(['status' => 'available']);
            }

            $table = RestaurantTable::query()->lockForUpdate()->findOrFail($data['table_id']);

            $checkin = TableCheckin::query()->create([
                'user_id' => $user->id,
                'restaurant_table_id' => $table->id,
                'checked_in_at' => now(),
            ]);

            $table->update(['status' => 'occupied']);

            return $checkin->load('table');
        });

        return response()->json([
            'message' => 'Checked in successfully.',
            'checkin' => [
                'id' => $result->id,
                'table_id' => $result->restaurant_table_id,
                'table_name' => $result->table?->name,
                'checked_in_at' => $result->checked_in_at?->toIso8601String(),
            ],
        ]);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $user = $request->user();

        $checkin = TableCheckin::query()
            ->where('user_id', $user->id)
            ->whereNull('checked_out_at')
            ->first();

        if (! $checkin) {
            return response()->json(['message' => 'No active check-in.'], 422);
        }

        DB::transaction(function () use ($checkin) {
            $checkin->update(['checked_out_at' => now()]);
            $checkin->table?->update(['status' => 'available']);
        });

        return response()->json(['message' => 'Checked out successfully.']);
    }
}
