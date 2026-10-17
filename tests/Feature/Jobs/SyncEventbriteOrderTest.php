<?php

use App\Jobs\RefreshEventbriteSales;
use App\Jobs\SyncEventbriteOrder;
use App\Models\Booking;
use App\Models\Screening;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

it('records the order as a booking for its screening and recounts sales', function () {
    Notification::fake();
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite(['GET orders/555/' => [
        'id' => '555',
        'event_id' => '1001',
        'email' => 'margaret@example.com',
        'name' => 'Margaret Jones',
        'status' => 'placed',
        'created' => '2026-10-01T18:00:00Z',
        'attendees' => [['ticket_class_name' => 'Adult', 'quantity' => 1, 'cancelled' => false, 'refunded' => false]],
    ]]);
    $screening = Screening::factory()->onEventbrite()->create();

    SyncEventbriteOrder::dispatchSync('555');

    expect(Booking::sole()->screening_id)->toBe($screening->id);
    expect(sentToEventbrite('GET', 'orders/555/')->sole()['expand'])->toBe('attendees');
    Queue::assertPushed(RefreshEventbriteSales::class, fn (RefreshEventbriteSales $job) => $job->screening->is($screening));
});

it('ignores orders for events with no screening', function () {
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite(['GET orders/555/' => ['id' => '555', 'event_id' => '9999', 'email' => 'margaret@example.com']]);

    SyncEventbriteOrder::dispatchSync('555');

    expect(Booking::count())->toBe(0);
    Queue::assertNotPushed(RefreshEventbriteSales::class);
});
