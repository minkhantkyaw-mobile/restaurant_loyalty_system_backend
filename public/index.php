<?php

use App\Support\WasmerBootstrap;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Map Wasmer DB_NAME -> Laravel DB_DATABASE before bootstrap
if (getenv('DB_NAME') && ! getenv('DB_DATABASE')) {
    putenv('DB_DATABASE='.getenv('DB_NAME'));
    $_ENV['DB_DATABASE'] = getenv('DB_NAME');
    $_SERVER['DB_DATABASE'] = getenv('DB_NAME');
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Ensure MySQL tables exist on Wasmer (sessions, users, etc.)
$app->booted(function () {
    WasmerBootstrap::migrateIfNeeded();
});

$app->handleRequest(Request::capture());
