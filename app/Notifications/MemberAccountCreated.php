<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberAccountCreated extends Notification implements ShouldQueue
{
    use Queueable;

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
            ->subject('You can now see your bookings on '.config('app.name'))
            ->greeting("Hello {$notifiable->name},")
            ->line('Thank you for booking with '.config('app.name').'. We have set up an account for you, so you can see all your bookings in one place.')
            ->line('There is no password to remember. Enter your email address on the sign-in page and we will email you a link that signs you straight in.')
            ->action('See your bookings', route('login'))
            ->line('Your tickets are still in the confirmation email from Eventbrite.');
    }
}
