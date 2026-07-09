<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo '<h2>PHP Version: ' . PHP_VERSION . '</h2>';
echo '<h3>Current Directory: ' . __DIR__ . '</h3>';
echo '<h3>Files here:</h3><ul>';
foreach (scandir(__DIR__) as $f) {
    echo '<li>' . $f . '</li>';
}
echo '</ul>';

echo '<h3>Parent directory:</h3><ul>';
foreach (scandir(dirname(__DIR__)) as $f) {
    echo '<li>' . $f . '</li>';
}
echo '</ul>';

echo '<h3>Bootstrap test:</h3>';
try {
    if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
        echo '<p style="color:red">vendor/autoload.php NOT FOUND</p>';
    } else {
        require __DIR__ . '/../vendor/autoload.php';
        echo '<p style="color:green">✓ autoload.php loaded</p>';
    }

    if (!file_exists(__DIR__ . '/../bootstrap/app.php')) {
        echo '<p style="color:red">bootstrap/app.php NOT FOUND</p>';
    } else {
        $app = require __DIR__ . '/../bootstrap/app.php';
        echo '<p style="color:green">✓ app bootstrapped</p>';
        echo '<p>Storage: ' . $app->storagePath() . '</p>';
    }
} catch (Throwable $e) {
    echo '<p style="color:red"><b>ERROR:</b> ' . $e->getMessage() . '</p>';
    echo '<pre>' . $e->getFile() . ':' . $e->getLine() . '</pre>';
}
