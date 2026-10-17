<?php

use App\Actions\Auth\SendSignInLink;
use App\Models\SignInSuppression;
use App\Models\User;
use App\Notifications\SignInAttempted;
use App\Notifications\SignInLink;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

it('emails a sign-in link to the account with the address, however it is typed', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'margaret@example.com']);

    app(SendSignInLink::class)('Margaret@Example.com');

    Notification::assertSentTo($user, SignInLink::class);
});

it('tells the owner of an address with no account that someone tried to sign in', function () {
    Notification::fake();

    app(SendSignInLink::class)('nobody@example.com');

    Notification::assertSentOnDemand(SignInAttempted::class, fn (SignInAttempted $notification, array $channels, AnonymousNotifiable $notifiable) => $notifiable->routes['mail'] === 'nobody@example.com');
});

it('does not email an address whose owner said an attempt was not them', function () {
    Notification::fake();
    SignInSuppression::suppress('nobody@example.com');

    app(SendSignInLink::class)('nobody@example.com');

    Notification::assertNothingSent();
});

it('stops emailing an address once it reaches the limit for the window', function () {
    Notification::fake();
    $user = User::factory()->create();

    foreach (range(1, SendSignInLink::EMAILS_PER_WINDOW + 1) as $attempt) {
        app(SendSignInLink::class)($user->email);
    }

    Notification::assertSentToTimes($user, SignInLink::class, SendSignInLink::EMAILS_PER_WINDOW);
});
