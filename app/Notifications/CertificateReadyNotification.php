<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CertificateReadyNotification extends Notification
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
            ->subject('🎓 Your Certificate is Ready: ' . $this->event->title)
            ->greeting('Congratulations ' . $notifiable->name . '!')
            ->line('Your certificate for **' . $this->event->title . '** is now available.')
            ->action('Download Certificate', url('/member/certificates'))
            ->line('Thank you for attending!');
    }

    public function toArray($notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'message'     => 'Your certificate for ' . $this->event->title . ' is ready!',
            'type'        => 'certificate',
        ];
    }
}
