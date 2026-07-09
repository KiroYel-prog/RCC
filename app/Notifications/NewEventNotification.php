<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewEventNotification extends Notification
{
    use Queueable;

    public function __construct(public Event $event) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Event: ' . $this->event->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new event has been posted: **' . $this->event->title . '**')
            ->line('📅 ' . $this->event->starts_at->format('F d, Y h:i A'))
            ->line('📍 ' . ($this->event->location ?? 'TBA'))
            ->when($this->event->description, fn($mail) => $mail->line($this->event->description))
            ->action('View & Register', url('/member/events/' . $this->event->id))
            ->line('Register now to secure your slot!');
    }

    public function toArray($notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'message'     => 'New event: ' . $this->event->title,
            'type'        => 'new_event',
        ];
    }
}
