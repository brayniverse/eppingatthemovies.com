<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class SignInLink extends Notification implements ShouldQueue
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
    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your sign-in link for '.config('app.name'))
            ->greeting("Hello {$notifiable->name},")
            ->line('Press the button below to sign in to '.config('app.name').'.')
            ->action('Sign me in', $this->signInUrl($notifiable))
            ->line('This link expires in '.self::expiresInMinutes().' minutes. If you did not ask to sign in, you can ignore this email.');
    }

    /**
     * Get the signed link that signs the user in, which stops working if their email address changes.
     */
    public function signInUrl(User $notifiable): string
    {
        return URL::temporarySignedRoute('login.link.show', now()->addMinutes(self::expiresInMinutes()), [
            'user' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
        ]);
    }

    /**
     * How long a sign-in link stays valid, matching Laravel's email verification links.
     */
    public static function expiresInMinutes(): int
    {
        return (int) config('auth.verification.expire', 60);
    }
}
