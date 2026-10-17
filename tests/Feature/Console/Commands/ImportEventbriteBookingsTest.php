<?php

use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use App\Notifications\MemberAccountCreated;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

/**
 * @return array<string, mixed>
 */
function importedOrder(string $id, string $email): array
{
    return [
        'id' => $id,
        'email' => $email,
        'name' => 'Buyer '.$id,
        'status' => 'placed',
        'created' => '2026-10-01T18:00:00Z',
        'attendees' => [['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => false, 'refunded' => false]],
    ];
}

it('imports every order across pages, welcoming only buyers for upcoming screenings', function () {
    Notification::fake();
    fakeEventbrite([
        'GET events/1001/orders/' => Http::sequence()
            ->push(['orders' => [importedOrder('1', 'upcoming@example.com')], 'pagination' => ['has_more_items' => true, 'continuation' => 'next-page']])
            ->push(['orders' => [importedOrder('2', 'upcoming-too@example.com')], 'pagination' => ['has_more_items' => false]]),
        'GET events/1002/orders/' => ['orders' => [importedOrder('3', 'past@example.com')], 'pagination' => ['has_more_items' => false]],
    ]);
    Screening::factory()->onEventbrite('1001')->create(['starts_at' => now()->addWeek()]);
    Screening::factory()->onEventbrite('1002')->past()->create();
    Screening::factory()->create();

    $this->artisan('eventbrite:import-bookings')->assertSuccessful();

    expect(Booking::pluck('eventbrite_order_id')->sort()->values()->all())->toBe(['1', '2', '3'])
        ->and(User::count())->toBe(3)
        ->and(sentToEventbrite('GET', 'events/1001/orders/')->last()['continuation'])->toBe('next-page');
    Notification::assertSentTimes(MemberAccountCreated::class, 2);
    Notification::assertNotSentTo(User::firstWhere('email', 'past@example.com'), MemberAccountCreated::class);
});

it('fails when Eventbrite is not configured', function () {
    config(['services.eventbrite.token' => null]);

    $this->artisan('eventbrite:import-bookings')->assertFailed();
});
