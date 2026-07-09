<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $certificates = $request->user()->certificates()->with('event')->latest()->get()
            ->map(function ($cert) {
                return [
                    'id' => $cert->id,
                    'event_title' => $cert->event?->title ?? $cert->event_title,
                    'event_date' => $cert->event_date,
                    'has_file' => !empty($cert->file_data),
                    'created_at' => $cert->created_at,
                ];
            });

        return response()->json($certificates);
    }

    public function download(Certificate $certificate, Request $request)
    {
        abort_if((int)$certificate->user_id !== (int)$request->user()->id, 403);

        if (!$certificate->file_data) {
            return response()->json(['message' => 'Certificate is still being processed'], 404);
        }

        // Return base64 PDF so Flutter can handle it
        $filename = 'certificate-' . str_replace(' ', '-', $certificate->event?->title ?? $certificate->event_title ?? 'certificate') . '.pdf';

        return response()->json([
            'filename' => $filename,
            'pdf_base64' => $certificate->file_data,
        ]);
    }
}
