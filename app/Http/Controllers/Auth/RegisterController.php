<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'required|string|max:20',
            'birthdate'   => 'required|date|before:today',
            'gender'      => 'required|in:male,female,other',
            'address'     => 'required|string|max:255',
            'city'        => 'required|string|max:100',
            'province'    => 'required|string|max:100',
            'zip_code'    => 'nullable|string|max:10',
            'address_lat' => 'nullable|numeric',
            'address_lng' => 'nullable|numeric',
            'password'    => 'required|min:8|confirmed',
        ], [
            'first_name.required'  => 'First name is required.',
            'last_name.required'   => 'Last name is required.',
            'email.required'       => 'Email address is required.',
            'email.unique'         => 'This email is already registered.',
            'phone.required'       => 'Phone number is required.',
            'birthdate.required'   => 'Birthdate is required.',
            'birthdate.before'     => 'Birthdate must be in the past.',
            'gender.required'      => 'Please select your gender.',
            'address.required'     => 'Home address is required.',
            'city.required'        => 'City is required.',
            'province.required'    => 'Province is required.',
            'password.min'         => 'Password must be at least 8 characters.',
            'password.confirmed'   => 'Passwords do not match.',
        ]);

        $fullName = trim($data['first_name'] . ' ' .
                    ($data['middle_name'] ? $data['middle_name'] . ' ' : '') .
                    $data['last_name']);

        $user = User::create([
            'name'             => $fullName,
            'first_name'       => $data['first_name'],
            'last_name'        => $data['last_name'],
            'middle_name'      => $data['middle_name'] ?? null,
            'email'            => $data['email'],
            'phone'            => $data['phone'],
            'birthdate'        => $data['birthdate'],
            'gender'           => $data['gender'],
            'address'          => $data['address'],
            'city'             => $data['city'],
            'province'         => $data['province'],
            'zip_code'         => $data['zip_code'] ?? null,
            'address_lat'      => $data['address_lat'] ?? null,
            'address_lng'      => $data['address_lng'] ?? null,
            'password'         => Hash::make($data['password']),
            'role'             => 'member',
            'profile_complete' => true,
        ]);

        Auth::login($user);

        return redirect()->route('member.dashboard');
    }
}
