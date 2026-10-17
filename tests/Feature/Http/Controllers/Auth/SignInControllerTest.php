<?php

use App\Models\User;
use App\Notifications\SignInAttempted;
use App\Notifications\SignInLink;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

it('asks for the password when the account has one', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->post(route('login.identify'), ['email' => $user->email])
        ->assertRedirect(route('login.password'));

    $this->get(route('login.password'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/login-password')
            ->where('email', $user->email));
    Notification::assertNothingSent();
});

it('emails a sign-in link when the account has no password', function () {
    Notification::fake();
    $user = User::factory()->withoutPassword()->create();

    $this->post(route('login.identify'), ['email' => $user->email])
        ->assertRedirect(route('login.check-email'));

    $this->get(route('login.check-email'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/check-email')
            ->where('email', $user->email));
    Notification::assertSentTo($user, SignInLink::class);
});

it('shows the same page for an address with no account and emails its owner', function () {
    Notification::fake();

    $this->post(route('login.identify'), ['email' => 'nobody@example.com'])
        ->assertRedirect(route('login.check-email'));

    Notification::assertSentOnDemand(SignInAttempted::class);
    $this->assertDatabaseMissing('users', ['email' => 'nobody@example.com']);
});

it('rejects a missing or malformed email address', function (array $payload, string $message) {
    $this->post(route('login.identify'), $payload)
        ->assertSessionHasErrors(['email' => $message]);
})->with([
    'missing' => [[], 'The email field is required.'],
    'malformed' => [['email' => 'not-an-email'], 'The email field must be a valid email address.'],
]);

it('sends people who skipped the first step back to it', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with(['login.password', 'login.check-email']);

it('limits how often one address can try the first step', function () {
    Notification::fake();

    foreach (range(1, 10) as $attempt) {
        $this->post(route('login.identify'), ['email' => "person{$attempt}@example.com"]);
    }

    $this->post(route('login.identify'), ['email' => 'another@example.com'])->assertTooManyRequests();
});
