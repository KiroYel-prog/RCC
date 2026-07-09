<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $registrations = $user->registrations()->with('event')->latest()->take(5)->get();
        $certificates = $user->certificates()->with('event')->latest()->take(5)->get();
        $notifications = $user->unreadNotifications()->take(5)->get();

        return response()->json([
            'registrations' => $registrations,
            'certificates' => $certificates,
            'notifications' => $notifications,
        ]);
    }
}
