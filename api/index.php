<?php

define('LARAVEL_START', microtime(true));

// Vercel has read-only filesystem except /tmp
// Redirect storage/framework writes to /tmp
$_ENV['APP_STORAGE'] = '/tmp';

// Set document root to public
$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../public';

// Fix script name for proper routing
if (!isset($_SERVER['SCRIPT_NAME'])) {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

// Maintenance mode check
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Load Composer autoloader
require __DIR__ . '/../vendor/autoload.php';

// Boot Laravel and handle the request
(require_once __DIR__ . '/../bootstrap/app.php')
    ->handleRequest(Illuminate\Http\Request::capture());
