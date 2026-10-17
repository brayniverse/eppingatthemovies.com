<?php

use App\Enums\Permission;
use App\Jobs\SyncEventbriteEvent;
use App\Models\Screening;
use Illuminate\Support\Facades\Queue;

it('queues another Eventbrite sync', function () {
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $screening = Screening::factory()->onEventbrite()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
        ->post(route('admin.programme.eventbrite-sync.store', $screening))
        ->assertRedirect(route('admin.programme.show', $screening));

    Queue::assertPushed(SyncEventbriteEvent::class, fn (SyncEventbriteEvent $job) => $job->screening->is($screening));
});

it('returns 403 when an editor retries an approved screening', function () {
    $screening = Screening::factory()->onEventbrite()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
        ->post(route('admin.programme.eventbrite-sync.store', $screening))
        ->assertForbidden();
});
