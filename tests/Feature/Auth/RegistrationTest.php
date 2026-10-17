<?php

use App\Models\SignInSuppression;
use App\Models\User;
use App\Notifications\SignInLink;
use Illuminate\Support\Facades\Notification;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users are emailed a sign-in link instead of choosing a password', function () {
    Notification::fake();
    SignInSuppression::suppress('test@example.com');

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'Test@Example.com',
    ]);

    $response->assertRedirect(route('login.check-email'));
    $this->assertGuest();

    $user = User::firstWhere('email', 'test@example.com');
    expect($user->password)->toBeNull()
        ->and($user->hasVerifiedEmail())->toBeFalse()
        ->and(SignInSuppression::isSuppressed('test@example.com'))->toBeFalse();
    Notification::assertSentTo($user, SignInLink::class);
});

test('registering with an existing email directs the user to sign in', function () {
    $user = User::factory()->withoutPassword()->create();

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => $user->email,
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors([
        'email' => 'An account with this email already exists. Sign in instead.',
    ]);
});
