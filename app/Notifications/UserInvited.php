<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class UserInvited extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * How long an invitation link stays valid.
     */
    public const int EXPIRES_IN_DAYS = 7;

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
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('You have been invited to '.config('app.name'))
            ->greeting("Hello {$notifiable->name},")
            ->line('You have been invited to sign in to '.config('app.name').'. Choose a password to set up your account.')
            ->action('Set your password', $this->invitationUrl($notifiable))
            ->line('This link expires in '.self::EXPIRES_IN_DAYS.' days. If it has expired, ask for a new invitation or reset your password from the sign-in page.');
    }

    /**
     * Get the signed link for accepting the invitation.
     */
    public function invitationUrl(User $notifiable): string
    {
        return URL::temporarySignedRoute('invitation.show', now()->addDays(self::EXPIRES_IN_DAYS), ['user' => $notifiable]);
    }
}
