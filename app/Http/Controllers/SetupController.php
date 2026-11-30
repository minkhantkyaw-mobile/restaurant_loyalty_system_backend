<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class SetupController extends Controller
{
    public function migrate(Request $request): JsonResponse
    {
        $expected = (string) env('SETUP_KEY', '');
        $provided = (string) $request->query('key', '');

        if ($expected === '' || ! hash_equals($expected, $provided)) {
            abort(403, 'Invalid setup key.');
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = Artisan::output();

            $seedOutput = null;
            if ($request->boolean('seed')) {
                Artisan::call('db:seed', ['--force' => true]);
                $seedOutput = Artisan::output();
            }

            return response()->json([
                'ok' => true,
                'migrate' => trim($migrateOutput),
                'seed' => $seedOutput ? trim($seedOutput) : null,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
