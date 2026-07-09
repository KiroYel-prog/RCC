<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompleteProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // Already complete — go to dashboard
        if ($user->profile_complete) {
            return redirect()->route('member.dashboard');
        }

        return view('auth.complete-profile', compact('user'));
    }

    public function save(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'phone'       => 'required|string|max:20',
            'birthdate'   => 'required|date|before:today',
            'gender'      => 'required|in:male,female,other',
            'address'     => 'required|string|max:255',
            'city'        => 'required|string|max:100',
            'province'    => 'required|string|max:100',
            'zip_code'    => 'nullable|string|max:10',
            'address_lat' => 'nullable|numeric',
            'address_lng' => 'nullable|numeric',
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required'  => 'Last name is required.',
            'phone.required'      => 'Phone number is required.',
            'birthdate.required'  => 'Birthdate is required.',
            'birthdate.before'    => 'Birthdate must be in the past.',
            'gender.required'     => 'Please select your gender.',
            'address.required'    => 'Home address is required.',
            'city.required'       => 'City is required.',
            'province.required'   => 'Province is required.',
        ]);

        $fullName = trim($data['first_name'] . ' ' .
                    ($data['middle_name'] ? $data['middle_name'] . ' ' : '') .
                    $data['last_name']);

        $user->update([
            'name'             => $fullName,
            'first_name'       => $data['first_name'],
            'last_name'        => $data['last_name'],
            'middle_name'      => $data['middle_name'] ?? null,
            'phone'            => $data['phone'],
            'birthdate'        => $data['birthdate'],
            'gender'           => $data['gender'],
            'address'          => $data['address'],
            'city'             => $data['city'],
            'province'         => $data['province'],
            'zip_code'         => $data['zip_code'] ?? null,
            'address_lat'      => $data['address_lat'] ?? null,
            'address_lng'      => $data['address_lng'] ?? null,
            'profile_complete' => true,
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'Profile completed! Welcome to Philippine Red Cross.');
    }
}
