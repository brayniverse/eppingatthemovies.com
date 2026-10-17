<?php

use App\Actions\Eventbrite\RecordEventbriteBooking;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use App\Notifications\MemberAccountCreated;
use Illuminate\Support\Facades\Notification;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function eventbriteOrder(array $overrides = []): array
{
    return [
        'id' => '555',
        'event_id' => '1001',
        'email' => 'Margaret@Example.com',
        'name' => 'Margaret Jones',
        'status' => 'placed',
        'created' => '2026-10-01T18:00:00Z',
        'attendees' => [
            ['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => false, 'refunded' => false],
            ['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => false, 'refunded' => false],
            ['ticket_class_name' => 'Child', 'quantity' => 1, 'cancelled' => false, 'refunded' => false],
        ],
        ...$overrides,
    ];
}

it('records the order as a booking with its tickets grouped by type', function () {
    Notification::fake();
    $screening = Screening::factory()->onEventbrite()->create();

    app(RecordEventbriteBooking::class)(eventbriteOrder(), $screening);

    expect(Booking::sole())
        ->screening_id->toBe($screening->id)
        ->eventbrite_order_id->toBe('555')
        ->email->toBe('margaret@example.com')
        ->name->toBe('Margaret Jones')
        ->status->toBe(BookingStatus::Confirmed)
        ->ticket_quantity->toBe(3)
        ->tickets->toBe([['name' => 'Adult', 'quantity' => 2], ['name' => 'Child', 'quantity' => 1]])
        ->placed_at->toEqual(now()->parse('2026-10-01 18:00:00'));
});

it('updates the existing booking when the order changes', function () {
    Notification::fake();
    $screening = Screening::factory()->onEventbrite()->create();
    app(RecordEventbriteBooking::class)(eventbriteOrder(), $screening);

    app(RecordEventbriteBooking::class)(eventbriteOrder(['attendees' => [
        ['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => false, 'refunded' => false],
        ['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => true, 'refunded' => false],
        ['ticket_class_name' => 'Child', 'quantity' => 1, 'cancelled' => false, 'refunded' => true],
    ]]), $screening);

    expect(Booking::sole())
        ->status->toBe(BookingStatus::Confirmed)
        ->ticket_quantity->toBe(1)
        ->tickets->toBe([['name' => 'Adult', 'quantity' => 1]]);
});

it('works out the booking status from the order', function (array $order, BookingStatus $status) {
    Notification::fake();

    app(RecordEventbriteBooking::class)(eventbriteOrder($order), Screening::factory()->onEventbrite()->create());

    expect(Booking::sole()->status)->toBe($status);
})->with([
    'refunded' => [['status' => 'refunded'], BookingStatus::Refunded],
    'deleted' => [['status' => 'deleted'], BookingStatus::Cancelled],
    'every ticket cancelled' => [['attendees' => [['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => true, 'refunded' => false]]], BookingStatus::Cancelled],
]);

it('skips orders with no email address yet', function () {
    app(RecordEventbriteBooking::class)(eventbriteOrder(['email' => '']), Screening::factory()->onEventbrite()->create());

    expect(Booking::count())->toBe(0)
        ->and(User::count())->toBe(0);
});

it('creates a verified account with no password for a new buyer and welcomes them', function () {
    Notification::fake();
    $screening = Screening::factory()->onEventbrite()->create(['starts_at' => now()->addWeek()]);

    app(RecordEventbriteBooking::class)(eventbriteOrder(), $screening);

    $member = User::sole();
    expect($member)
        ->email->toBe('margaret@example.com')
        ->name->toBe('Margaret Jones')
        ->password->toBeNull()
        ->and($member->hasVerifiedEmail())->toBeTrue()
        ->and($member->roles)->toBeEmpty();
    Notification::assertSentTo($member, MemberAccountCreated::class);
});

it('creates an account without welcoming the buyer when the screening has passed', function () {
    Notification::fake();
    $screening = Screening::factory()->onEventbrite()->past()->create();

    app(RecordEventbriteBooking::class)(eventbriteOrder(), $screening);

    expect(User::count())->toBe(1);
    Notification::assertNothingSent();
});

it('links the booking to an existing account without changing it or emailing', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create(['email' => 'margaret@example.com', 'name' => 'Peggy']);

    app(RecordEventbriteBooking::class)(eventbriteOrder(), Screening::factory()->onEventbrite()->create());

    expect(User::sole())
        ->name->toBe('Peggy')
        ->email_verified_at->toBeNull()
        ->and($user->bookings()->count())->toBe(1);
    Notification::assertNothingSent();
});
