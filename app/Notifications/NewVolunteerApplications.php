<?php

namespace App\Notifications;

use App\Models\VolunteerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class NewVolunteerApplications extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  Collection<int, VolunteerApplication>  $applications
     */
    public function __construct(public Collection $applications) {}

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
        $application = $this->applications->first();
        $roles = $this->applications->map(fn (VolunteerApplication $application) => $application->volunteerRole->title)->join(', ', ' and ');

        return (new MailMessage)
            ->subject("New volunteer application: {$application->name}")
            ->line("{$application->name} has offered to help as: {$roles}.")
            ->action('Review applications', route('admin.applications.index'));
    }
}
