<?php

use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

it('shows the member their own bookings, split into upcoming and past', function () {
    $this->freezeTime();
    $user = User::factory()->create(['email' => 'margaret@example.com']);
    $later = Booking::factory()->for(Screening::factory()->onEventbrite()->state(['starts_at' => now()->addWeeks(2)]))->create(['email' => 'margaret@example.com']);
    $sooner = Booking::factory()->for(Screening::factory()->onEventbrite('1002')->state(['starts_at' => now()->addWeek()]))->create(['email' => 'margaret@example.com']);
    $past = Booking::factory()->for(Screening::factory()->onEventbrite('1003')->state(['starts_at' => now()->subWeek()]))->refunded()->create(['email' => 'margaret@example.com']);
    Booking::factory()->create(['email' => 'someone-else@example.com']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')
            ->where('emailVerified', true)
            ->has('upcomingBookings', 2)
            ->where('upcomingBookings.0.id', $sooner->id)
            ->where('upcomingBookings.1.id', $later->id)
            ->where('upcomingBookings.0.tickets', [['name' => 'Adult', 'quantity' => 2]])
            ->has('pastBookings', 1)
            ->where('pastBookings.0.id', $past->id)
            ->where('pastBookings.0.status', 'refunded'));
});

it('hides bookings until the email address is verified', function () {
    $user = User::factory()->unverified()->create();
    Booking::factory()->create(['email' => $user->email]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('emailVerified', false)
            ->has('upcomingBookings', 0)
            ->has('pastBookings', 0));
});
