<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function download(Certificate $certificate)
    {
        $filename = 'certificate-' . str_replace(' ', '-', $certificate->event?->title ?? $certificate->event_title ?? 'certificate') . '-' . $certificate->user->name . '.pdf';

        if ($certificate->file_data) {
            $pdfContent = base64_decode($certificate->file_data);
            return response($pdfContent, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        // Regenerate on-the-fly if no file_data
        try {
            $event = $certificate->event->load('facilitators');
            $user  = $certificate->user;

            $layout = \App\Models\CertificateLayout::where('event_id', $event->id)->first();
            $fields = $layout ? $layout->fields : \App\Models\CertificateLayout::defaultFields();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.template', [
                'user'         => $user,
                'event'        => $event,
                'templatePath' => null,
                'fields'       => $fields,
                'logos'        => $layout ? ($layout->logos ?? []) : [],
            ])->setPaper('a4', 'landscape');

            $pdfContent = $pdf->output();
            $certificate->update(['file_data' => base64_encode($pdfContent)]);

            return response($pdfContent, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } catch (\Exception $e) {
            return response('Error: ' . $e->getMessage(), 500);
        }
    }
}
