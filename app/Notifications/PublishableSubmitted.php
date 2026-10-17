<?php

namespace App\Notifications;

use App\Concerns\HasPublishingWorkflow;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PublishableSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  Model&HasPublishingWorkflow  $publishable
     */
    public function __construct(public Model $publishable, public User $submitter) {}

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
        $title = $this->publishable->publishingTitle();

        return (new MailMessage)
            ->subject("Review requested: {$title}")
            ->line("{$this->submitter->name} has submitted {$title} for review.")
            ->action('Review it', $this->publishable->adminUrl());
    }
}
