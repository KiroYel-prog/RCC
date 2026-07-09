<?php

namespace App\Console\Commands;

use App\Models\PendingEventNotification;
use App\Models\User;
use Illuminate\Console\Command;

class SendNewEventEmails extends Command
{
    protected $signature   = 'events:send-new-event-emails';
    protected $description = 'Send email notifications for newly created events';

    public function handle(): void
    {
        $pending = PendingEventNotification::with('event')->get();

        if ($pending->isEmpty()) return;

        $apiKey = config('services.brevo.api_key');
        if (!$apiKey) {
            $this->error('BREVO_API_KEY not set!');
            return;
        }

        foreach ($pending as $item) {
            if (!$item->event) {
                $item->delete();
                continue;
            }

            $event = $item->event;
            $this->info("Sending emails for: {$event->title}");

            User::where('role', 'member')
                ->whereNotNull('email')
                ->select('id', 'name', 'email')
                ->chunk(20, function ($users) use ($event, $apiKey) {
                    foreach ($users as $user) {
                        try {
                            $this->sendBrevoEmail($apiKey, $user, $event);
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::warning('Email failed for ' . $user->email . ': ' . $e->getMessage());
                        }
                    }
                });

            $item->delete();
            $this->info("Done for: {$event->title}");
        }
    }

    private function sendBrevoEmail(string $apiKey, $user, $event): void
    {
        $payload = [
            'sender'      => [
                'email' => config('mail.from.address', 'yelsalamatin06@gmail.com'),
                'name'  => config('mail.from.name', 'Philippine Red Cross'),
            ],
            'to'          => [['email' => $user->email, 'name' => $user->name]],
            'subject'     => 'New Event: ' . $event->title,
            'htmlContent' => '
                <p>Hello ' . htmlspecialchars($user->name) . '!</p>
                <p>A new event has been posted: <strong>' . htmlspecialchars($event->title) . '</strong></p>
                <p>📅 ' . $event->starts_at->format('F d, Y h:i A') . '</p>
                <p>📍 ' . htmlspecialchars($event->location ?? 'TBA') . '</p>
                <p><a href="' . url('/member/events/' . $event->id) . '">View & Register</a></p>
                <p>Register now to secure your slot!</p>
            ',
        ];

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'api-key: ' . $apiKey,
                'content-type: application/json',
            ],
            CURLOPT_TIMEOUT => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            throw new \Exception('Brevo API error ' . $httpCode . ': ' . $response);
        }
    }
}
