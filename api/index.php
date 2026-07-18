<?php

define('LARAVEL_START', microtime(true));

$tmpStorage = '/tmp/storage';
@mkdir("$tmpStorage/framework/cache/data", 0755, true);
@mkdir("$tmpStorage/framework/sessions", 0755, true);
@mkdir("$tmpStorage/framework/views", 0755, true);
@mkdir("$tmpStorage/logs", 0755, true);
@mkdir("$tmpStorage/app/public", 0755, true);

$_SERVER['DOCUMENT_ROOT'] = '/var/task/public';

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

try {
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->useStoragePath($tmpStorage);
    $app->handleRequest(Illuminate\Http\Request::capture());
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<h1>Error</h1>";
    echo "<p><strong>" . get_class($e) . "</strong>: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>File: " . htmlspecialchars($e->getFile()) . ":" . $e->getLine() . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
