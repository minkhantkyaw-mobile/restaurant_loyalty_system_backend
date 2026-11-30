<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Map Wasmer DB_NAME -> Laravel DB_DATABASE before bootstrap
if (getenv('DB_NAME') && ! getenv('DB_DATABASE')) {
    putenv('DB_DATABASE='.getenv('DB_NAME'));
    $_ENV['DB_DATABASE'] = getenv('DB_NAME');
    $_SERVER['DB_DATABASE'] = getenv('DB_NAME');
}

// Wasmer Edge defaults (override via env/secrets when needed)
$wasmerDefaults = [
    'LOG_CHANNEL' => 'stderr',
    'LOG_STACK' => 'stderr',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'FILESYSTEM_DISK' => 'local',
];
foreach ($wasmerDefaults as $key => $value) {
    if (! getenv($key) && empty($_ENV[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

$autoload = __DIR__.'/../vendor/autoload.php';
if (! file_exists($autoload)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Laravel vendor/ missing.\n";
    echo "Git push alone does not ship Composer dependencies.\n";
    echo "Fix: run ./scripts/wasmer-prepare.sh && wasmer deploy\n";
    echo "Or open /diag.php for details.\n";
    exit(1);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $autoload;

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
