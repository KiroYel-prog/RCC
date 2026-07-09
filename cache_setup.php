<?php
/**
 * Performance Cache Setup
 * Visit: http://rcc.free.nf/cache_setup.php
 * DELETE after running!
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo '<h2 style="font-family:sans-serif;">Performance Cache Setup</h2>';

$commands = [
    'config:cache'  => 'Config cached',
    'route:cache'   => 'Routes cached',
    'view:cache'    => 'Views cached',
    'event:cache'   => 'Events cached',
];

foreach ($commands as $cmd => $label) {
    try {
        Artisan::call($cmd);
        echo '<p style="color:green;font-family:sans-serif;">✓ ' . $label . '</p>';
    } catch(Exception $e) {
        echo '<p style="color:orange;font-family:sans-serif;">⚠ ' . $cmd . ': ' . $e->getMessage() . '</p>';
    }
}

echo '<hr>';
echo '<p style="font-family:sans-serif;color:green;font-weight:bold;">✓ Done! Site should load faster now.</p>';
echo '<p style="font-family:sans-serif;color:red;font-weight:bold;">⚠ DELETE this file immediately!</p>';
