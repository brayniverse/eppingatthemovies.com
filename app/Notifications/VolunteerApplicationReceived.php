<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VolunteerApplicationReceived extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  list<string>  $roleTitles
     */
    public function __construct(public array $roleTitles) {}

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
        $roles = collect($this->roleTitles)->join(', ', ' and ');

        return (new MailMessage)
            ->subject('Thanks for offering to volunteer')
            ->greeting("Hello {$notifiable->name},")
            ->line("Thank you for offering to help as: {$roles}.")
            ->line('One of our volunteer coordinators will be in touch soon. If your application is approved, we will email you to say so.');
    }
}
