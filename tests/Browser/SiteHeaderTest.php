<?php

use App\Enums\Permission;
use App\Models\User;

it('offers guests a sign in link instead of my bookings', function () {
    visit('/whats-on')
        ->assertSeeLink('Sign in')
        ->assertDontSee('My bookings');
});

it('shows a signed-in visitor their name and an account menu', function () {
    $this->actingAs(User::factory()->create(['name' => 'Margaret Rutherford', 'email' => 'margaret@example.com']));

    visit('/whats-on')
        ->assertSee('Margaret')
        ->assertDontSeeLink('Sign in')
        ->click('.eatm-account-trigger')
        ->assertSee('Signed in as Margaret Rutherford')
        ->assertSee('margaret@example.com')
        ->assertSeeLink('My bookings')
        ->assertSeeLink('Settings')
        ->assertDontSeeLink('Admin')
        ->assertSee('Sign out')
        ->assertNoJavaScriptErrors()
        ->wait(0.5)
        ->assertNoAccessibilityIssues(3);
});

it('links to admin from the account menu for volunteers with admin access', function () {
    $this->actingAs(userWithPermissions(Permission::ProgrammeView));

    visit('/whats-on')
        ->click('.eatm-account-trigger')
        ->assertSeeLink('Admin');
});

it('marks the account menu as current on my bookings', function () {
    $this->actingAs(User::factory()->create());

    visit('/dashboard')
        ->assertPresent('.eatm-account-trigger[data-current]')
        ->assertDontSee('Volunteer tools');
});

it('signs the visitor out from the account menu', function () {
    $this->actingAs(User::factory()->create());

    visit('/whats-on')
        ->click('.eatm-account-trigger')
        ->click('[data-test="logout-button"]')
        ->assertSeeLink('Sign in');

    $this->assertGuest();
});

it('puts the account links in the mobile menu', function () {
    $this->actingAs(User::factory()->create(['name' => 'Margaret Rutherford']));

    visit('/')
        ->on()->mobile()
        ->click('[aria-label="Open menu"]')
        ->assertSeeIn('#mobile-menu', 'Signed in as Margaret Rutherford')
        ->assertSeeIn('#mobile-menu', 'My bookings')
        ->assertSeeIn('#mobile-menu', 'Settings')
        ->assertSeeIn('#mobile-menu', 'Sign out')
        ->assertNoAccessibilityIssues(3);
});

it('puts the sign in link in the mobile menu for guests', function () {
    visit('/visit')
        ->on()->mobile()
        ->click('[aria-label="Open menu"]')
        ->assertSeeIn('#mobile-menu', 'Sign in')
        ->assertDontSee('Signed in as');
});
