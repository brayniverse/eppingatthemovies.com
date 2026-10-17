<?php

use App\Models\SignInSuppression;
use App\Models\User;
use App\Notifications\SignInLink;
use Illuminate\Support\Facades\Notification;

function signInUrl(User $user): string
{
    return (new SignInLink)->signInUrl($user);
}

it('signs the user in from the link and remembers them', function () {
    $user = User::factory()->withoutPassword()->create();

    $response = $this->get(signInUrl($user))->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $response->assertCookie(auth()->guard()->getRecallerName());
});

it('verifies the email address and counts as confirming the password', function () {
    $user = User::factory()->withoutPassword()->unverified()->create();

    $this->get(signInUrl($user));

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $this->get(route('security.edit'))->assertOk();
});

it('lifts a suppression on the address', function () {
    $user = User::factory()->withoutPassword()->create();
    SignInSuppression::suppress($user->email);

    $this->get(signInUrl($user));

    expect(SignInSuppression::isSuppressed($user->email))->toBeFalse();
});

it('sends users with two-factor authentication to the challenge without signing them in', function () {
    $user = User::factory()->withTwoFactor()->create();

    $this->get(signInUrl($user))
        ->assertRedirect(route('two-factor.login'))
        ->assertSessionHas('login.id', $user->id);

    $this->assertGuest();
});

it('signs out a different user who opens the link', function () {
    $user = User::factory()->withTwoFactor()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($otherUser)->get(signInUrl($user))->assertRedirect(route('two-factor.login'));

    $this->assertGuest();
    $this->get(route('security.edit'))->assertRedirect(route('login'));
});

it('rejects an expired link', function () {
    $user = User::factory()->withoutPassword()->create();
    $url = signInUrl($user);

    $this->travel(SignInLink::expiresInMinutes() + 1)->minutes();

    $this->get($url)->assertForbidden();
    $this->assertGuest();
});

it('rejects a link sent before the email address changed', function () {
    $user = User::factory()->withoutPassword()->create();
    $url = signInUrl($user);

    $user->update(['email' => 'new@example.com']);

    $this->get($url)->assertForbidden();
    $this->assertGuest();
});

it('emails a link from the password step instead of asking for the password', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->withSession(['sign_in.email' => $user->email])
        ->post(route('login.link.store'))
        ->assertRedirect(route('login.check-email'));

    Notification::assertSentTo($user, SignInLink::class);
});

it('emails a signed-in user a link to confirm it is them', function () {
    Notification::fake();
    $user = User::factory()->withoutPassword()->create();

    $this->actingAs($user)
        ->from(route('password.confirm'))
        ->post(route('password.confirm.link'))
        ->assertRedirect(route('password.confirm'))
        ->assertSessionHas('status');

    Notification::assertSentTo($user, SignInLink::class);
});
