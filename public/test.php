<?php
echo 'PHP: ' . PHP_VERSION . '<br>';
echo 'Dir: ' . __DIR__ . '<br>';
echo 'Vendor: ' . (file_exists(__DIR__.'/../vendor/autoload.php') ? 'YES' : 'NO') . '<br>';
echo '.env: ' . (file_exists(__DIR__.'/../.env') ? 'YES' : 'NO') . '<br>';
echo 'Storage: ' . (is_dir(__DIR__.'/../storage') ? 'YES' : 'NO') . '<br>';
