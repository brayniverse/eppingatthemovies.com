<?php

use App\Enums\EventbriteSyncStatus;
use App\Jobs\SyncEventbriteEvent;
use App\Models\Screening;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

it('records a successful sync', function () {
    $this->freezeSecond();
    fakeEventbrite();
    $screening = Screening::factory()->draft()->create(['eventbrite_sync_status' => EventbriteSyncStatus::Pending]);

    SyncEventbriteEvent::dispatchSync($screening);

    expect($screening->fresh())
        ->eventbrite_sync_status->toBe(EventbriteSyncStatus::Synced)
        ->eventbrite_synced_at->toEqual(now());
});

it("records Eventbrite's explanation when the sync fails", function () {
    fakeEventbrite([
        'GET events/1001/' => Http::response(['error' => 'NOT_AUTHORIZED', 'error_description' => 'You do not have permission to access this event.'], 403),
    ]);
    $screening = Screening::factory()->onEventbrite()->create(['eventbrite_sync_status' => EventbriteSyncStatus::Pending]);

    expect(fn () => SyncEventbriteEvent::dispatchSync($screening))->toThrow(RequestException::class);

    expect($screening->fresh())
        ->eventbrite_sync_status->toBe(EventbriteSyncStatus::Failed)
        ->eventbrite_sync_error->toBe('You do not have permission to access this event.');
});
