<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Certificate;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events'       => Event::count(),
            'total_members'      => User::where('role', 'member')->count(),
            'total_certificates' => Certificate::count(),
            'upcoming_events'    => Event::where('starts_at', '>', now())->count(),
        ];

        $recentEvents = Event::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEvents'));
    }
}
