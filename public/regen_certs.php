<?php
/**
 * Regenerate all certificates that have no file_data
 * Visit: https://web-production-4987a.up.railway.app/regen_certs.php
 * DELETE after use!
 */
set_time_limit(300);
ini_set('display_errors', 1);

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Certificate;
use App\Models\CertificateLayout;
use Barryvdh\DomPDF\Facade\Pdf;

echo '<h2>Certificate Regeneration</h2>';

$certs = Certificate::whereNull('file_data')->orWhere('file_data', '')->with(['user', 'event.facilitators'])->get();
echo '<p>Found ' . $certs->count() . ' certificates without file_data</p>';

$success = 0;
$failed  = 0;

foreach ($certs as $cert) {
    try {
        $event  = $cert->event;
        $user   = $cert->user;
        $layout = CertificateLayout::where('event_id', $event->id)->first();
        $fields = $layout ? $layout->fields : CertificateLayout::defaultFields();

        $pdf = Pdf::loadView('certificates.template', [
            'user'         => $user,
            'event'        => $event,
            'templatePath' => null,
            'fields'       => $fields,
        ])->setPaper('a4', 'landscape');

        $cert->update(['file_data' => base64_encode($pdf->output())]);
        echo '<p style="color:green">✓ ' . $user->name . ' - ' . $event->title . '</p>';
        $success++;
    } catch (\Exception $e) {
        echo '<p style="color:red">✗ ' . ($cert->user->name ?? 'Unknown') . ': ' . $e->getMessage() . '</p>';
        $failed++;
    }
    flush();
}

echo '<h3>Done! Success: ' . $success . ' | Failed: ' . $failed . '</h3>';
echo '<p style="color:red;font-weight:bold;">DELETE this file now!</p>';
