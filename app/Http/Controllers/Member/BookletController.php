<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\BloodDonation;
use App\Models\MedicalRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookletController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $medical  = MedicalRecord::where('user_id', $user->id)->latest()->first();
        $unlocked = $medical !== null && $medical->extraction_status === 'success';

        $donations = $unlocked
            ? BloodDonation::where('user_id', $user->id)->orderByDesc('donated_at')->get()
            : collect();

        $nextEligible = $unlocked
            ? BloodDonation::nextEligibleDate($user->id)
            : null;

        $donationEvents = $donations->map(fn($d) => [
            'title'           => ($d->status === 'completed' ? '🩸 ' : '❌ ') . ($d->venue ?? 'Donation'),
            'start'           => $d->donated_at->format('Y-m-d'),
            'backgroundColor' => $d->status === 'completed' ? '#dc3545' : '#6c757d',
            'borderColor'     => $d->status === 'completed' ? '#b02a37' : '#5a6268',
            'extendedProps'   => [
                'venue'      => $d->venue ?? '—',
                'blood_type' => $d->blood_type ?? '—',
                'volume'     => $d->volume_ml ? $d->volume_ml . ' mL' : '—',
                'status'     => $d->status,
                'notes'      => $d->notes ?? '',
            ],
        ])->values();

        return view('member.booklet.index', compact('user', 'medical', 'unlocked', 'donations', 'nextEligible', 'donationEvents'));
    }

    public function resetMedical()
    {
        MedicalRecord::where('user_id', Auth::id())->delete();
        return redirect()->route('member.booklet.index')->with('success', 'Medical record cleared. Please upload again.');
    }

    public function uploadMedical(Request $request)
    {
        $request->validate([
            'medical_record'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'blood_type'      => 'required|string|max:10',
            'hemoglobin'      => 'required|string|max:20',
            'blood_pressure'  => 'required|string|max:20',
            'weight'          => 'required|string|max:20',
            'exam_date'       => 'required|date|before_or_equal:today',
            'doctor_name'     => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $file = $request->file('medical_record');
        $mime = $file->getMimeType();
        $data = base64_encode(file_get_contents($file->getRealPath()));

        MedicalRecord::updateOrCreate(
            ['user_id' => $user->id],
            [
                'file_data_mime'     => $mime,
                'file_data'          => $data,
                'original_name'      => $file->getClientOriginalName(),
                'blood_type'         => $request->blood_type,
                'hemoglobin'         => $request->hemoglobin,
                'blood_pressure'     => $request->blood_pressure,
                'weight'             => $request->weight,
                'exam_date'          => $request->exam_date,
                'doctor_name'        => $request->doctor_name,
                'extraction_status'  => 'success',
                'extraction_notes'   => null,
                'verified'           => true,
            ]
        );

        return back()->with('success', 'Medical record uploaded and verified! Your booklet is now unlocked.');
    }

    public function downloadPdf()
    {
        $user    = Auth::user();
        $medical = MedicalRecord::where('user_id', $user->id)->latest()->first();

        if (!$medical || $medical->extraction_status !== 'success') {
            return back()->with('error', 'Upload your medical record first to unlock the booklet.');
        }

        $donations    = BloodDonation::where('user_id', $user->id)->orderByDesc('donated_at')->get();
        $nextEligible = BloodDonation::nextEligibleDate($user->id);

        try {
            $pdf     = Pdf::loadView('member.booklet.pdf', compact('user', 'medical', 'donations', 'nextEligible'))
                ->setPaper([0, 0, 396, 612], 'portrait');
            $content  = $pdf->output();
            $filename = 'blood-donor-booklet-' . str_replace(' ', '-', $user->name) . '.pdf';
            return response($content, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } catch (\Exception $e) {
            return response('PDF Error: ' . $e->getMessage(), 500);
        }
    }
}
