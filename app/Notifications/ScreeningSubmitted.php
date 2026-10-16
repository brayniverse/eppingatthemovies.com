<?php

namespace App\Notifications;

use App\Models\Screening;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScreeningSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Screening $screening, public User $submitter) {}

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
            ->subject("Review requested: {$this->screening->title}")
            ->line("{$this->submitter->name} has submitted {$this->screening->title} for review.")
            ->action('Review screening', route('admin.programme.show', $this->screening));
    }
}
