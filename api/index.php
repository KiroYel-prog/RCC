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
    
    $request = Illuminate\Http\Request::capture();
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle($request);
    
    // Debug: show response info before sending
    error_log("Response status: " . $response->getStatusCode());
    error_log("Response content length: " . strlen($response->getContent()));
    
    $response->send();
    $kernel->terminate($request, $response);
} catch (\Throwable $e) {
    http_response_code(500);
    echo "<h1>" . get_class($e) . "</h1>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>" . htmlspecialchars($e->getFile()) . ":" . $e->getLine() . "</p>";
}
