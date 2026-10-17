<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class SignInAttempted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * How long the link for saying the attempt was not them stays valid.
     */
    public const int EXPIRES_IN_DAYS = 30;

    public function __construct(public string $email) {}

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
            ->subject('Someone tried to sign in to '.config('app.name'))
            ->line('Someone tried to sign in to '.config('app.name')." with this email address ({$this->email}), but there is no account for it.")
            ->line('If it was you, you can create an account with this email address.')
            ->action('Create an account', route('register'))
            ->line('If it was not you, you do not need to do anything. To stop us emailing you about sign-in attempts, [let us know it was not you]('.$this->notMeUrl().').');
    }

    /**
     * Get the signed link for saying the sign-in attempt was not them.
     */
    public function notMeUrl(): string
    {
        return URL::temporarySignedRoute('login.not-me', now()->addDays(self::EXPIRES_IN_DAYS), ['email' => $this->email]);
    }
}
