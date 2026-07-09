<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $registrations = $user->registrations()->with('event')->latest()->get();
        // $registrations items have ->status directly (not pivot)
        $certificates  = $user->certificates()->with('event')->latest()->get();
        $notifications = $user->unreadNotifications()->take(5)->get();

        return view('member.dashboard', compact('registrations', 'certificates', 'notifications'));
    }
}
