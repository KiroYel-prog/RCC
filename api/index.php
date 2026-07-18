<?php
// Temporary debug - remove after fixing
echo "PHP is working. Version: " . PHP_VERSION;
echo "<br>DIR: " . __DIR__;
echo "<br>Vendor exists: " . (file_exists(__DIR__ . '/../vendor/autoload.php') ? 'YES' : 'NO');
echo "<br>Bootstrap exists: " . (file_exists(__DIR__ . '/../bootstrap/app.php') ? 'YES' : 'NO');
echo "<br>Storage writable: " . (is_writable('/tmp') ? 'YES' : 'NO');

// Test loading autoloader
try {
    require __DIR__ . '/../vendor/autoload.php';
    echo "<br>Autoloader: OK";
} catch (\Throwable $e) {
    echo "<br>Autoloader ERROR: " . $e->getMessage();
}

// Test booting Laravel
try {
    $tmpStorage = '/tmp/storage';
    @mkdir("$tmpStorage/framework/cache/data", 0755, true);
    @mkdir("$tmpStorage/framework/sessions", 0755, true);
    @mkdir("$tmpStorage/framework/views", 0755, true);
    @mkdir("$tmpStorage/logs", 0755, true);
    
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->useStoragePath($tmpStorage);
    echo "<br>Laravel boot: OK";
    echo "<br>Laravel version: " . $app->version();
} catch (\Throwable $e) {
    echo "<br>Laravel ERROR: " . $e->getMessage();
    echo "<br>File: " . $e->getFile() . ":" . $e->getLine();
}
