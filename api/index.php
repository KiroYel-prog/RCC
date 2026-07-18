<?php

define('LARAVEL_START', microtime(true));

// Vercel read-only filesystem — use /tmp for writable storage
$tmpStorage = '/tmp/storage';
@mkdir("$tmpStorage/framework/cache/data", 0755, true);
@mkdir("$tmpStorage/framework/sessions", 0755, true);
@mkdir("$tmpStorage/framework/views", 0755, true);
@mkdir("$tmpStorage/logs", 0755, true);
@mkdir("$tmpStorage/app/public", 0755, true);

$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../public';

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);
$app->handleRequest(Illuminate\Http\Request::capture());
