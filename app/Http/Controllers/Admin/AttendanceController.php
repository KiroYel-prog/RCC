<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\CertificateLayout;
use App\Notifications\CertificateReadyNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index(Event $event)
    {
        $registrations = $event->registrations()->with('user')->get();
        return view('admin.attendance.index', compact('event', 'registrations'));
    }

    public function markAttended(Request $request, Event $event)
    {
        set_time_limit(120); // Give enough time for PDF generation + emails

        $request->validate([
            'attended' => 'array',
            'attended.*' => 'exists:registrations,id',
        ]);

        // Mark all as absent first
        $event->registrations()->update(['status' => 'absent']);

        // Mark selected as attended
        if ($request->attended) {
            Registration::whereIn('id', $request->attended)
                ->update(['status' => 'attended']);

            // Generate certificates for attended members
            foreach (Registration::whereIn('id', $request->attended)->with(['user', 'event'])->get() as $reg) {
                $this->generateCertificate($reg);
            }
        }

        return back()->with('success', 'Attendance saved and certificates generated.');
    }

    private function generateCertificate(Registration $registration): void
    {
        $user  = $registration->user;
        $event = $registration->event;
        $event->load('facilitators');

        $existing = Certificate::where('user_id', $user->id)->where('event_id', $event->id)->first();
        if ($existing) return;

        // Get layout fields (custom or default)
        $layout = CertificateLayout::where('event_id', $event->id)->first();
        $fields = $layout ? $layout->fields : CertificateLayout::defaultFields();

        $templatePath = $event->certificate_template
            ? storage_path('app/public/' . $event->certificate_template)
            : null;

        // Verify template exists
        if ($templatePath && !file_exists($templatePath)) {
            $templatePath = null;
        }

        try {
            $pdf = Pdf::loadView('certificates.template', [
                'user'         => $user,
                'event'        => $event,
                'templatePath' => $templatePath,
                'fields'       => $fields,
                'logos'        => $layout ? ($layout->logos ?? []) : [],
            ])->setPaper('a4', 'landscape');

            $pdfContent = $pdf->output();
            $filename   = 'certificates/' . $user->id . '_' . $event->id . '_' . time() . '.pdf';

            // Try to save to disk, fallback to DB storage
            try {
                Storage::disk('public')->put($filename, $pdfContent);
            } catch (\Exception $e) {
                $filename = 'db:' . $user->id . '_' . $event->id;
            }

            Certificate::create([
                'user_id'     => $user->id,
                'event_id'    => $event->id,
                'event_title' => $event->title,
                'event_date'  => $event->starts_at->toDateString(),
                'file_path'   => $filename,
                'file_data'   => base64_encode($pdfContent),
            ]);

            // Send notification — wrapped so email failure won't crash attendance
            try {
                $user->notify(new CertificateReadyNotification($event));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Certificate email failed: ' . $e->getMessage());
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Certificate generation failed: ' . $e->getMessage(), [
                'user_id'  => $user->id,
                'event_id' => $event->id,
            ]);
        }
    }
}
