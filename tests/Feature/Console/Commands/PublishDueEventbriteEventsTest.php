<?php

use App\Enums\EventbriteSyncStatus;
use App\Jobs\SyncEventbriteEvent;
use App\Models\Screening;
use Illuminate\Support\Facades\Queue;

it('queues syncs for synced events whose announce date has passed', function () {
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $due = Screening::factory()->onEventbrite()->create(['visible_after' => now()->subMinute(), 'eventbrite_sync_status' => EventbriteSyncStatus::Synced]);
    Screening::factory()->onEventbrite('1002')->hidden()->create(['eventbrite_sync_status' => EventbriteSyncStatus::Synced]);
    Screening::factory()->onEventbrite('1003')->create(['eventbrite_published_at' => now(), 'eventbrite_sync_status' => EventbriteSyncStatus::Synced]);
    Screening::factory()->onEventbrite('1004')->create(['eventbrite_sync_status' => EventbriteSyncStatus::Failed]);
    Screening::factory()->onEventbrite('1005')->draft()->create(['eventbrite_sync_status' => EventbriteSyncStatus::Synced]);

    $this->artisan('eventbrite:publish-due')->assertSuccessful();

    Queue::assertPushedTimes(SyncEventbriteEvent::class, 1);
    Queue::assertPushed(SyncEventbriteEvent::class, fn (SyncEventbriteEvent $job) => $job->screening->is($due));
});
