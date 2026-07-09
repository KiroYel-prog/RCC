<?php

namespace App\Console\Commands;

use App\Models\Registration;
use App\Notifications\EventReminderNotification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';
    protected $description = 'Send 15-minute reminders to registered members';

    public function handle(): void
    {
        $now = Carbon::now();
        $window = $now->copy()->addMinutes(15);

        // Find registrations where event starts within 14-16 min window and not yet notified
        $registrations = Registration::with(['user', 'event'])
            ->where('status', 'registered')
            ->where('notified_upcoming', false)
            ->whereHas('event', function ($q) use ($now, $window) {
                $q->whereBetween('starts_at', [$now->copy()->addMinutes(14), $window->copy()->addMinutes(1)]);
            })
            ->get();

        foreach ($registrations as $registration) {
            $registration->user->notify(new EventReminderNotification($registration->event));
            $registration->update(['notified_upcoming' => true]);
            $this->info("Reminded: {$registration->user->name} for {$registration->event->title}");
        }

        $this->info("Done. {$registrations->count()} reminders sent.");
    }
}
