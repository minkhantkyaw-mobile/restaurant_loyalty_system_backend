<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('Admin/Settings/Index', [
            'settings' => [
                'points_per_currency' => PointSetting::getValue('points_per_currency', '1'),
                'currency' => PointSetting::getValue('currency', 'MMK'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'points_per_currency' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'max:10'],
        ]);

        PointSetting::setValue('points_per_currency', (string) $data['points_per_currency']);
        PointSetting::setValue('currency', $data['currency']);

        return back()->with('success', 'Settings updated.');
    }
}
