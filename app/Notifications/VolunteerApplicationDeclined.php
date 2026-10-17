<?php

namespace App\Notifications;

use App\Models\VolunteerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VolunteerApplicationDeclined extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public VolunteerApplication $application) {}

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
        $message = (new MailMessage)
            ->subject("Your application: {$this->application->volunteerRole->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Thank you for offering to be a {$this->application->volunteerRole->title} volunteer. We are not able to take you on for this role at the moment.");

        if (filled($this->application->decision_message)) {
            $message->line($this->application->decision_message);
        }

        return $message->line('Please do apply again or for another role in the future.');
    }
}
