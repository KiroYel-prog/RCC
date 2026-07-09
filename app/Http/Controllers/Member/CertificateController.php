<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Auth::user()->certificates()->with('event')->latest()->get();
        return view('member.certificates.index', compact('certificates'));
    }

    public function download(Certificate $certificate)
    {
        // Admin can download any certificate, member can only download their own
        if (!auth()->user()->isAdmin()) {
            abort_if((int)$certificate->user_id !== (int)Auth::id(), 403);
        }

        $filename = 'certificate-' . str_replace(' ', '-', $certificate->event?->title ?? $certificate->event_title ?? 'certificate') . '.pdf';

        if ($certificate->file_data) {
            $pdfContent = base64_decode($certificate->file_data);
            return response($pdfContent, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return back()->with('error', 'Certificate is being processed. Please try again in a few minutes.');
    }
}
