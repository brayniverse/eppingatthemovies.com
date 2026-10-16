<?php

namespace App\Notifications;

use App\Models\Screening;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScreeningRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Screening $screening, public User $reviewer, public string $reason) {}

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
            ->subject("Changes requested: {$this->screening->title}")
            ->line("{$this->reviewer->name} has sent {$this->screening->title} back to draft:")
            ->line($this->reason)
            ->action('Edit screening', route('admin.programme.show', $this->screening));
    }
}
