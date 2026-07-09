<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo '<h2>DB Check</h2>';

// Check columns
$cols = DB::select("SHOW COLUMNS FROM facilitators");
echo '<h3>facilitators columns:</h3><ul>';
foreach($cols as $c) echo '<li>' . $c->Field . ' (' . $c->Type . ')</li>';
echo '</ul>';

$cols2 = DB::select("SHOW COLUMNS FROM events WHERE Field LIKE '%template%'");
echo '<h3>events template columns:</h3><ul>';
foreach($cols2 as $c) echo '<li>' . $c->Field . '</li>';
echo '</ul>';

$cols3 = DB::select("SHOW COLUMNS FROM certificates WHERE Field LIKE '%data%'");
echo '<h3>certificates data columns:</h3><ul>';
foreach($cols3 as $c) echo '<li>' . $c->Field . '</li>';
echo '</ul>';

// Check GD
echo '<h3>GD Extension:</h3>';
echo extension_loaded('gd') ? '<p style="color:green">✓ GD loaded</p>' : '<p style="color:red">✗ GD NOT loaded</p>';
if (extension_loaded('gd')) {
    $info = gd_info();
    echo '<p>PNG support: ' . ($info['PNG Support'] ? 'YES' : 'NO') . '</p>';
    echo '<p>JPEG support: ' . ($info['JPEG Support'] ? 'YES' : 'NO') . '</p>';
}

// Check facilitators with esign_data
echo '<h3>Facilitators:</h3>';
$facs = DB::table('facilitators')->get();
foreach($facs as $f) {
    $dataLen = isset($f->esign_data) && $f->esign_data ? strlen($f->esign_data) : 0;
    $dataStart = $dataLen > 0 ? substr($f->esign_data, 0, 50) : 'EMPTY';
    echo '<p>' . $f->name . ' - esign_data start: <code>' . htmlspecialchars($dataStart) . '</code></p>';
    if ($dataLen > 0) {
        echo '<p>Image preview: <img src="' . $f->esign_data . '" style="max-height:60px;border:1px solid red;"></p>';
    }
}
