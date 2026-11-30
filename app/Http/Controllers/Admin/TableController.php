<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TableController extends Controller
{
    public function index(): Response
    {
        $tables = RestaurantTable::query()
            ->with(['activeCheckin.user:id,name,member_code,phone'])
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/Tables/Index', [
            'tables' => $tables,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        RestaurantTable::query()->create([
            ...$data,
            'status' => 'available',
        ]);

        return back()->with('success', 'Table created.');
    }

    public function update(Request $request, RestaurantTable $table): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', 'in:available,occupied'],
        ]);

        $table->update($data);

        return back()->with('success', 'Table updated.');
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        $table->delete();

        return back()->with('success', 'Table deleted.');
    }
}
