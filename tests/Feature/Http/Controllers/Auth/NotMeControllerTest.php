<?php

use App\Models\SignInSuppression;
use App\Notifications\SignInAttempted;
use Inertia\Testing\AssertableInertia as Assert;

it('asks before stopping sign-in emails, so opening the link changes nothing', function () {
    $url = (new SignInAttempted('nobody@example.com'))->notMeUrl();

    $this->get($url)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/not-me')
            ->where('email', 'nobody@example.com'));

    expect(SignInSuppression::isSuppressed('nobody@example.com'))->toBeFalse();
});

it('stops sign-in emails to the address', function () {
    $url = (new SignInAttempted('nobody@example.com'))->notMeUrl();

    $this->post($url)->assertRedirect(route('login'));

    expect(SignInSuppression::isSuppressed('nobody@example.com'))->toBeTrue();
});

it('rejects a link for a different address', function () {
    $url = (new SignInAttempted('nobody@example.com'))->notMeUrl();

    $this->post(str_replace('nobody%40example.com', 'victim%40example.com', $url))->assertForbidden();

    expect(SignInSuppression::isSuppressed('victim@example.com'))->toBeFalse();
});
