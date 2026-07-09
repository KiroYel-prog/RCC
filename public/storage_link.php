<?php
/**
 * InfinityFree Storage Link Creator
 * Visit: http://rcc.free.nf/certificate-system/public/storage_link.php
 * DELETE this file after running!
 */

$target = realpath(__DIR__ . '/../storage/app/public');
$link   = __DIR__ . '/storage';

echo '<h2>Storage Link Setup</h2>';
echo 'Target: ' . $target . '<br>';
echo 'Link: ' . $link . '<br><br>';

if (!$target || !is_dir($target)) {
    echo '<p style="color:red;">ERROR: storage/app/public folder not found at: ' . __DIR__ . '/../storage/app/public</p>';
    exit;
}

if (is_link($link)) {
    echo '<p style="color:orange;">Storage link already exists.</p>';
} elseif (is_dir($link)) {
    echo '<p style="color:orange;">Storage folder already exists (not a symlink).</p>';
} else {
    if (@symlink($target, $link)) {
        echo '<p style="color:green;font-size:18px;"><b>✅ Storage symlink created!</b></p>';
    } else {
        // Symlink not available — create a PHP proxy
        mkdir($link, 0755, true);
        file_put_contents($link . '/.htaccess', 'Options -Indexes
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^(.*)$ index.php?file=$1 [L,QSA]
');
        file_put_contents($link . '/index.php', '<?php
$file = realpath(__DIR__ . "/../../storage/app/public/" . ltrim($_GET["file"] ?? "", "/"));
$base = realpath(__DIR__ . "/../../storage/app/public");
if ($file && strpos($file, $base) === 0 && is_file($file)) {
    $mime = mime_content_type($file) ?: "application/octet-stream";
    header("Content-Type: " . $mime);
    header("Content-Length: " . filesize($file));
    readfile($file);
} else {
    http_response_code(404);
    echo "File not found";
}
');
        echo '<p style="color:green;font-size:18px;"><b>✅ Storage proxy created (symlink not available).</b></p>';
    }
}

echo '<p style="color:red;font-weight:bold;font-size:16px;">⚠️ DELETE THIS FILE NOW via FTP!</p>';
echo '<p>Delete: /htdocs/certificate-system/public/storage_link.php</p>';
