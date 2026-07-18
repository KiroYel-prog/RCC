<?php

define('LARAVEL_START', microtime(true));

// Setup /tmp storage for Vercel's read-only filesystem
$tmpStorage = '/tmp/storage/framework';
foreach (['cache/data', 'sessions', 'views'] as $dir) {
    if (!is_dir("$tmpStorage/$dir")) {
        mkdir("$tmpStorage/$dir", 0755, true);
    }
}
if (!is_dir('/tmp/storage/logs')) {
    mkdir('/tmp/storage/logs', 0755, true);
}
if (!is_dir('/tmp/storage/app/public')) {
    mkdir('/tmp/storage/app/public', 0755, true);
}

// Point storage to /tmp on Vercel
putenv('APP_STORAGE=/tmp/storage');

$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../public';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';

if (!isset($_SERVER['SCRIPT_NAME'])) {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

// Maintenance mode
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoloader
require __DIR__ . '/../vendor/autoload.php';

// Boot Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->useStoragePath('/tmp/storage');

$app->handleRequest(Illuminate\Http\Request::capture());
