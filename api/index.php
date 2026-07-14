<?php

// Vercel entry point — forwards all requests to Laravel's public/index.php

define('LARAVEL_START', microtime(true));

// Point to Laravel's public directory as document root
$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../public';

// Maintenance mode check
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Load Composer autoloader
require __DIR__ . '/../vendor/autoload.php';

// Boot Laravel and handle request
(require_once __DIR__ . '/../bootstrap/app.php')
    ->handleRequest(Illuminate\Http\Request::capture());
