<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BloodDonation;
use App\Models\MedicalRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookletController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $medical = MedicalRecord::where('user_id', $user->id)->latest()->first();
        $unlocked = $medical !== null && $medical->extraction_status === 'success';

        $donations = $unlocked
            ? BloodDonation::where('user_id', $user->id)->orderByDesc('donated_at')->get()
            : collect();

        $nextEligible = $unlocked
            ? BloodDonation::nextEligibleDate($user->id)
            : null;

        return response()->json([
            'unlocked' => $unlocked,
            'medical' => $medical ? [
                'blood_type' => $medical->blood_type,
                'hemoglobin' => $medical->hemoglobin,
                'blood_pressure' => $medical->blood_pressure,
                'weight' => $medical->weight,
                'exam_date' => $medical->exam_date,
                'doctor_name' => $medical->doctor_name,
                'verified' => $medical->verified,
            ] : null,
            'donations' => $donations,
            'next_eligible_date' => $nextEligible,
            'total_donations' => $donations->where('status', 'completed')->count(),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'medical_record' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'blood_type' => 'required|string|max:10',
            'hemoglobin' => 'required|string|max:20',
            'blood_pressure' => 'required|string|max:20',
            'weight' => 'required|string|max:20',
            'exam_date' => 'required|date|before_or_equal:today',
            'doctor_name' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $file = $request->file('medical_record');
        $mime = $file->getMimeType();
        $data = base64_encode(file_get_contents($file->getRealPath()));

        $medical = MedicalRecord::updateOrCreate(
            ['user_id' => $user->id],
            [
                'file_data_mime' => $mime,
                'file_data' => $data,
                'original_name' => $file->getClientOriginalName(),
                'blood_type' => $request->blood_type,
                'hemoglobin' => $request->hemoglobin,
                'blood_pressure' => $request->blood_pressure,
                'weight' => $request->weight,
                'exam_date' => $request->exam_date,
                'doctor_name' => $request->doctor_name,
                'extraction_status' => 'success',
                'extraction_notes' => null,
                'verified' => true,
            ]
        );

        return response()->json([
            'message' => 'Medical record uploaded successfully! Your booklet is now unlocked.',
            'medical' => $medical,
        ], 201);
    }

    public function deleteMedical(Request $request)
    {
        MedicalRecord::where('user_id', $request->user()->id)->delete();

        return response()->json(['message' => 'Medical record cleared.']);
    }

    public function download(Request $request)
    {
        $user = $request->user();
        $medical = MedicalRecord::where('user_id', $user->id)->latest()->first();

        if (!$medical || $medical->extraction_status !== 'success') {
            return response()->json(['message' => 'Upload your medical record first to unlock the booklet'], 403);
        }

        $donations = BloodDonation::where('user_id', $user->id)->orderByDesc('donated_at')->get();
        $nextEligible = BloodDonation::nextEligibleDate($user->id);

        try {
            $pdf = Pdf::loadView('member.booklet.pdf', compact('user', 'medical', 'donations', 'nextEligible'))
                ->setPaper([0, 0, 396, 612], 'portrait');
            $content = base64_encode($pdf->output());

            return response()->json([
                'filename' => 'blood-donor-booklet-' . str_replace(' ', '-', $user->name) . '.pdf',
                'pdf_base64' => $content,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'PDF generation failed: ' . $e->getMessage()], 500);
        }
    }
}
