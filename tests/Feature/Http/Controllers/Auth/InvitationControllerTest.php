<?php

use App\Models\User;
use App\Notifications\UserInvited;
use Inertia\Testing\AssertableInertia as Assert;

function invitationUrl(User $user): string
{
    return (new UserInvited)->invitationUrl($user);
}

it('shows the set-password form from a valid invitation link', function () {
    $user = User::factory()->withoutPassword()->unverified()->create();

    $this->get(invitationUrl($user))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/accept-invitation')
            ->where('email', $user->email));
});

it('sets the password, verifies the email and signs the user in', function () {
    $user = User::factory()->withoutPassword()->unverified()->create();

    $this->post(invitationUrl($user), ['password' => 'password', 'password_confirmation' => 'password'])
        ->assertRedirect(route('dashboard'));

    $user->refresh();

    $this->assertAuthenticatedAs($user);
    expect($user->password)->not->toBeNull()
        ->and($user->hasVerifiedEmail())->toBeTrue();
});

it('rejects an expired invitation link', function () {
    $user = User::factory()->withoutPassword()->create();
    $url = invitationUrl($user);

    $this->travel(UserInvited::EXPIRES_IN_DAYS + 1)->days();

    $this->get($url)->assertForbidden();
});

it('rejects a link with a tampered signature', function () {
    $user = User::factory()->withoutPassword()->create();
    $other = User::factory()->withoutPassword()->create();

    $this->get(str_replace("invitation/{$user->id}", "invitation/{$other->id}", invitationUrl($user)))
        ->assertForbidden();
});

it('sends people who already set a password to the sign-in page', function () {
    $user = User::factory()->create();
    $password = $user->password;

    $this->post(invitationUrl($user), ['password' => 'new-password', 'password_confirmation' => 'new-password'])
        ->assertRedirect(route('login'));

    $this->assertGuest();
    expect($user->fresh()->password)->toBe($password);
});

it('requires the password to be confirmed', function () {
    $user = User::factory()->withoutPassword()->create();

    $this->post(invitationUrl($user), ['password' => 'password', 'password_confirmation' => 'different'])
        ->assertSessionHasErrors(['password' => 'The password field confirmation does not match.']);

    expect($user->fresh()->password)->toBeNull();
});
