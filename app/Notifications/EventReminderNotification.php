<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class EventReminderNotification extends Notification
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
            ->subject('⏰ Reminder: ' . $this->event->title . ' starts in 15 minutes!')
            ->greeting('Hey ' . $notifiable->name . '!')
            ->line('Your event **' . $this->event->title . '** is starting in 15 minutes!')
            ->line('📅 ' . $this->event->starts_at->format('F d, Y h:i A'))
            ->line('📍 ' . ($this->event->location ?? 'TBA'))
            ->action('View Event', url('/member/events/' . $this->event->id))
            ->line('Don\'t be late!');
    }

    public function toArray($notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'message'     => $this->event->title . ' starts in 15 minutes!',
            'type'        => 'reminder',
        ];
    }
}
