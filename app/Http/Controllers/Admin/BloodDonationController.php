<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodDonation;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class BloodDonationController extends Controller
{
    public function index()
    {
        $members   = User::where('role', 'member')->orderBy('name')->get();
        $donations = BloodDonation::with('user')->orderByDesc('donated_at')->paginate(20);
        return view('admin.blood-donations.index', compact('members', 'donations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'donated_at' => 'required|date',
            'venue'      => 'nullable|string|max:255',
            'blood_type' => 'nullable|string|max:5',
            'volume_ml'  => 'nullable|numeric|min:0',
            'status'     => 'required|in:completed,deferred',
            'notes'      => 'nullable|string',
        ]);

        BloodDonation::create($request->only(['user_id','donated_at','venue','blood_type','volume_ml','status','notes']));

        return back()->with('success', 'Donation record added.');
    }

    public function destroy(BloodDonation $bloodDonation)
    {
        $bloodDonation->delete();
        return back()->with('success', 'Record deleted.');
    }

    public function medicalRecords()
    {
        $records = MedicalRecord::with('user')->latest()->paginate(20);
        return view('admin.blood-donations.medical-records', compact('records'));
    }

    public function verifyMedical(MedicalRecord $medicalRecord)
    {
        $medicalRecord->update(['verified' => true]);
        return back()->with('success', 'Medical record verified.');
    }
}
