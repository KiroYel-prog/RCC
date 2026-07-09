<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Notifications\EventRegisteredNotification;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $registeredIds = $user->registrations()->pluck('event_id');

        $upcomingEvents = Event::where('is_active', true)
            ->where('is_archived', false)
            ->where('starts_at', '>', now())
            ->whereNotIn('id', $registeredIds)
            ->orderBy('starts_at')
            ->get();

        $myEvents = $user->registrations()->with('event')->get();

        return response()->json([
            'upcoming' => $upcomingEvents,
            'my_events' => $myEvents,
        ]);
    }

    public function show(Event $event)
    {
        $registration = Registration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->first();

        return response()->json([
            'event' => $event,
            'registration' => $registration,
        ]);
    }

    public function register(Event $event, Request $request)
    {
        $user = $request->user();

        $exists = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Already registered for this event'], 400);
        }

        if ($event->starts_at->isPast()) {
            return response()->json(['message' => 'This event has already passed'], 400);
        }

        $registration = Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => 'registered',
        ]);

        $user->notify(new EventRegisteredNotification($event));

        return response()->json([
            'message' => 'Successfully registered!',
            'registration' => $registration,
        ], 201);
    }
}
