<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('member.profile.edit', compact('user'));
    }

    public function update(Request $request)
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
        ]);

        $fullName = trim($data['first_name'] . ' ' .
                    ($data['middle_name'] ? $data['middle_name'] . ' ' : '') .
                    $data['last_name']);

        $user->update(array_merge($data, ['name' => $fullName]));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // OAuth users may not have a password
        if ($user->oauth_provider && !$user->password) {
            return back()->with('error', 'Password change is not available for social login accounts.');
        }

        $request->validate([
            'current_password' => 'required',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully!');
    }
}
