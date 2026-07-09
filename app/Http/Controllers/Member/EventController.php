<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Notifications\EventRegisteredNotification;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $registeredIds = $user->registrations()->pluck('event_id');

        $upcomingEvents = Event::where('is_active', true)
            ->where('is_archived', false)
            ->where('starts_at', '>', now())
            ->whereNotIn('id', $registeredIds)
            ->orderBy('starts_at')
            ->get();

        $myEvents = $user->registrations()->with('event')->get();

        return view('member.events.index', compact('upcomingEvents', 'myEvents'));
    }

    public function show(Event $event)
    {
        $user = Auth::user();
        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        return view('member.events.show', compact('event', 'registration'));
    }

    public function register(Event $event)
    {
        $user = Auth::user();

        $exists = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You are already registered for this event.');
        }

        if ($event->starts_at->isPast()) {
            return back()->with('error', 'This event has already passed.');
        }

        Registration::create([
            'user_id'  => $user->id,
            'event_id' => $event->id,
            'status'   => 'registered',
        ]);

        $user->notify(new EventRegisteredNotification($event));

        return back()->with('success', 'Successfully registered! You will receive a reminder 15 minutes before the event.');
    }
}
