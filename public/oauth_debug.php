<?php
/**
 * OAuth Debug - visit after Google redirects back
 * https://web-production-4987a.up.railway.app/oauth_debug.php
 * DELETE after debugging!
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<h2>OAuth Debug</h2>';
echo '<h3>GET params:</h3><pre>' . print_r($_GET, true) . '</pre>';
echo '<h3>SESSION:</h3><pre>';

session_start();
print_r($_SESSION);
echo '</pre>';

echo '<h3>ENV Check:</h3>';
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo 'GOOGLE_CLIENT_ID: ' . (config('services.google.client_id') ? substr(config('services.google.client_id'), 0, 20) . '...' : 'NOT SET') . '<br>';
echo 'GOOGLE_REDIRECT: ' . config('services.google.redirect') . '<br>';
echo 'APP_URL: ' . config('app.url') . '<br>';
echo 'SESSION_DRIVER: ' . config('session.driver') . '<br>';

if (isset($_GET['code'])) {
    echo '<h3>Trying to get Google user...</h3>';
    try {
        $socialUser = Laravel\Socialite\Facades\Socialite::driver('google')->stateless()->user();
        echo '<p style="color:green">✓ Got user: ' . $socialUser->getEmail() . '</p>';
        echo '<p>Name: ' . $socialUser->getName() . '</p>';
        echo '<p>ID: ' . $socialUser->getId() . '</p>';
    } catch(\Exception $e) {
        echo '<p style="color:red">ERROR: ' . $e->getMessage() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    }
}
