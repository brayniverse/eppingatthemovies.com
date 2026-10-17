<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SponsorEnquiryReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $name) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Thanks for offering to support Epping at the Movies')
            ->greeting("Hello {$this->name},")
            ->line('Thank you for getting in touch about supporting Epping at the Movies.')
            ->line('One of our team will reply by email soon to talk through how you would like to help.');
    }
}
