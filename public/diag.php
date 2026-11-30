<?php
/**
 * Temporary Wasmer diagnostic — delete after the app boots.
 * Visit: /diag.php
 */
header('Content-Type: application/json; charset=utf-8');

$root = dirname(__DIR__);
$autoload = $root.'/vendor/autoload.php';

$info = [
    'ok' => true,
    'php' => PHP_VERSION,
    'sapi' => PHP_SAPI,
    'cwd' => getcwd(),
    'root' => $root,
    'vendor_autoload' => file_exists($autoload),
    'artisan' => file_exists($root.'/artisan'),
    'storage_writable' => is_writable($root.'/storage'),
    'bootstrap_cache_writable' => is_writable($root.'/bootstrap/cache'),
    'extensions' => [
        'pdo' => extension_loaded('pdo'),
        'pdo_mysql' => extension_loaded('pdo_mysql'),
        'mbstring' => extension_loaded('mbstring'),
        'openssl' => extension_loaded('openssl'),
        'tokenizer' => extension_loaded('tokenizer'),
        'xml' => extension_loaded('xml'),
        'ctype' => extension_loaded('ctype'),
        'json' => extension_loaded('json'),
        'fileinfo' => extension_loaded('fileinfo'),
    ],
    'env' => [
        'APP_KEY_set' => (bool) (getenv('APP_KEY') ?: ($_ENV['APP_KEY'] ?? '')),
        'APP_KEY_placeholder' => str_contains((string) (getenv('APP_KEY') ?: ($_ENV['APP_KEY'] ?? '')), 'GENERATE_THIS'),
        'DB_CONNECTION' => getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? null),
        'DB_HOST_set' => (bool) (getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '')),
        'DB_NAME' => getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? null),
        'DB_DATABASE' => getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? null),
        'SETUP_KEY_set' => (bool) (getenv('SETUP_KEY') ?: ($_ENV['SETUP_KEY'] ?? '')),
        'SESSION_DRIVER' => getenv('SESSION_DRIVER') ?: ($_ENV['SESSION_DRIVER'] ?? null),
        'CACHE_STORE' => getenv('CACHE_STORE') ?: ($_ENV['CACHE_STORE'] ?? null),
        'LOG_CHANNEL' => getenv('LOG_CHANNEL') ?: ($_ENV['LOG_CHANNEL'] ?? null),
    ],
];

if (! $info['vendor_autoload']) {
    $info['ok'] = false;
    $info['error'] = 'vendor/autoload.php missing. Git deploy does not include /vendor. Run: ./scripts/wasmer-prepare.sh && wasmer deploy';
}

echo json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
