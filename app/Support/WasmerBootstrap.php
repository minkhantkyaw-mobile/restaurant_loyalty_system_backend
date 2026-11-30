<?php

namespace App\Support;

use Illuminate\Contracts\Console\Kernel;
use Throwable;

class WasmerBootstrap
{
    protected static bool $ran = false;

    /**
     * Run migrations (and optional seed) once per PHP process on Wasmer.
     */
    public static function migrateIfNeeded(): void
    {
        if (static::$ran) {
            return;
        }

        static::$ran = true;

        if (getenv('DB_NAME') && ! getenv('DB_DATABASE')) {
            putenv('DB_DATABASE='.getenv('DB_NAME'));
            $_ENV['DB_DATABASE'] = getenv('DB_NAME');
            $_SERVER['DB_DATABASE'] = getenv('DB_NAME');
        }

        if (! getenv('DB_HOST') && empty($_ENV['DB_HOST'] ?? null)) {
            return;
        }

        if (filter_var(getenv('AUTO_MIGRATE') ?: ($_ENV['AUTO_MIGRATE'] ?? 'true'), FILTER_VALIDATE_BOOLEAN) === false) {
            return;
        }

        try {
            /** @var Kernel $kernel */
            $kernel = app(Kernel::class);
            $kernel->call('migrate', ['--force' => true]);

            $runSeed = filter_var(getenv('RUN_SEED') ?: ($_ENV['RUN_SEED'] ?? 'false'), FILTER_VALIDATE_BOOLEAN);
            if ($runSeed) {
                $kernel->call('db:seed', ['--force' => true]);
            }
        } catch (Throwable $e) {
            error_log('Wasmer auto-migrate failed: '.$e->getMessage());
        }
    }
}
