<?php

namespace App\Actions\Auth;

use App\Models\SignInSuppression;
use App\Models\User;
use App\Notifications\SignInAttempted;
use App\Notifications\SignInLink;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class SendSignInLink
{
    /**
     * How many sign-in emails an address can be sent in each window.
     */
    public const int EMAILS_PER_WINDOW = 3;

    /**
     * How long the window for counting sign-in emails lasts.
     */
    public const int WINDOW_SECONDS = 600;

    /**
     * Email a sign-in link to the account with this address, or tell the owner of an address
     * with no account that someone tried to sign in with it.
     *
     * Emails beyond the limit for the address, and attempts on addresses whose owner said it
     * was not them, are silently dropped, so the response never depends on either.
     */
    public function __invoke(string $email): void
    {
        $email = Str::lower($email);

        RateLimiter::attempt('sign-in-link:'.$email, self::EMAILS_PER_WINDOW, function () use ($email) {
            $user = User::firstWhere('email', $email);

            if ($user !== null) {
                $user->notify(new SignInLink);
            } elseif (! SignInSuppression::isSuppressed($email)) {
                Notification::route('mail', $email)->notify(new SignInAttempted($email));
            }
        }, self::WINDOW_SECONDS);
    }
}
