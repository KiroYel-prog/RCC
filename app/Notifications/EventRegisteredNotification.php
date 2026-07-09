<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EventRegisteredNotification extends Notification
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
            ->subject('Event Registration Confirmed: ' . $this->event->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have successfully registered for **' . $this->event->title . '**.')
            ->line('📅 Date: ' . $this->event->starts_at->format('F d, Y h:i A'))
            ->line('📍 Location: ' . ($this->event->location ?? 'TBA'))
            ->action('View Event', url('/member/events/' . $this->event->id))
            ->line('See you there!');
    }

    public function toArray($notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'message'     => 'You registered for ' . $this->event->title,
            'type'        => 'registered',
        ];
    }
}
