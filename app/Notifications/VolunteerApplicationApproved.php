<?php

namespace App\Notifications;

use App\Models\VolunteerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VolunteerApplicationApproved extends Notification implements ShouldQueue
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
            ->subject("Welcome to the team: {$this->application->volunteerRole->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your application to be a {$this->application->volunteerRole->title} volunteer has been approved. Welcome aboard!");

        if (filled($this->application->decision_message)) {
            $message->line($this->application->decision_message);
        }

        return $message;
    }
}
