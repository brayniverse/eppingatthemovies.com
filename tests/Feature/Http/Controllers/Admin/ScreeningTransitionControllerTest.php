<?php

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Jobs\SyncEventbriteEvent;
use App\Models\Screening;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

it('applies the transition and returns to the screening', function () {
    Notification::fake();
    $screening = Screening::factory()->inReview()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
        ->post(route('admin.programme.transitions.store', [$screening, 'approve']))
        ->assertRedirect(route('admin.programme.show', $screening));

    expect($screening->fresh()->status)->toBe(PublishingStatus::Approved);
});

it('queues an Eventbrite sync when a screening is approved', function () {
    Notification::fake();
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $screening = Screening::factory()->inReview()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
        ->post(route('admin.programme.transitions.store', [$screening, 'approve']));

    Queue::assertPushed(SyncEventbriteEvent::class, fn (SyncEventbriteEvent $job) => $job->screening->is($screening));
});

it('shows missing details as an error', function () {
    $screening = Screening::factory()->bareDraft()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
        ->post(route('admin.programme.transitions.store', [$screening, 'submit']))
        ->assertSessionHasErrors(['transition' => 'Add a date and time, a venue, an adult price and a capacity first.']);
});

it('returns 403 for a transition that does not apply to the current status', function () {
    $screening = Screening::factory()->draft()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
        ->post(route('admin.programme.transitions.store', [$screening, 'cancel']))
        ->assertForbidden();
});

it('returns 404 for an unknown transition', function () {
    $screening = Screening::factory()->draft()->create();

    $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
        ->post(route('admin.programme.transitions.store', [$screening, 'publish-everything']))
        ->assertNotFound();
});

it('returns 404 to users without a programme permission', function () {
    $screening = Screening::factory()->draft()->create();

    $this->actingAs(userWithPermissions(Permission::UsersManage))
        ->post(route('admin.programme.transitions.store', [$screening, 'submit']))
        ->assertNotFound();
});
