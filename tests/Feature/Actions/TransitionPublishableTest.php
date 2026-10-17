<?php

use App\Actions\TransitionPublishable;
use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use App\Models\Screening;
use App\Notifications\PublishableApproved;
use App\Notifications\PublishableRejected;
use App\Notifications\PublishableSubmitted;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Notification::fake();
});

it('moves the screening to the new status and records who did it', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);

    app(TransitionPublishable::class)($screening, PublishingTransition::Submit, $editor, 'Ready to go');

    expect($screening->fresh()->status)->toBe(PublishingStatus::InReview);

    $this->assertDatabaseHas('publishing_reviews', [
        'reviewable_type' => 'screening',
        'reviewable_id' => $screening->id,
        'user_id' => $editor->id,
        'transition' => 'submit',
        'from_status' => 'draft',
        'to_status' => 'in_review',
        'comment' => 'Ready to go',
    ]);
});

it('refuses to submit a draft that is missing details', function () {
    $screening = Screening::factory()->bareDraft()->create();

    expect(fn () => app(TransitionPublishable::class)($screening, PublishingTransition::Submit, userWithPermissions(Permission::ProgrammeEdit)))
        ->toThrow(ValidationException::class, 'Add a date and time, a venue, an adult price and a capacity first.');

    expect($screening->fresh()->status)->toBe(PublishingStatus::Draft);
    $this->assertDatabaseCount('publishing_reviews', 0);
});

it('allows sending an incomplete screening back to draft', function () {
    $screening = Screening::factory()->bareDraft()->inReview()->create();

    app(TransitionPublishable::class)($screening, PublishingTransition::Withdraw, userWithPermissions(Permission::ProgrammeEdit));

    expect($screening->fresh()->status)->toBe(PublishingStatus::Draft);
});

it('requires a comment to reject', function () {
    $screening = Screening::factory()->inReview()->create();

    expect(fn () => app(TransitionPublishable::class)($screening, PublishingTransition::Reject, userWithPermissions(Permission::ProgrammePublish), ' '))
        ->toThrow(ValidationException::class, 'Explain why so the submitter knows what to change.');
});

it('emails other publishers when a screening is submitted', function () {
    $publisher = userWithPermissions(Permission::ProgrammePublish);
    $submittingPublisher = userWithPermissions(Permission::ProgrammeEdit, Permission::ProgrammePublish);
    $editor = userWithPermissions(Permission::ProgrammeEdit);

    app(TransitionPublishable::class)(Screening::factory()->draft()->create(), PublishingTransition::Submit, $submittingPublisher);

    Notification::assertSentTo($publisher, PublishableSubmitted::class);
    Notification::assertNotSentTo([$submittingPublisher, $editor], PublishableSubmitted::class);
});

it('emails the submitter when their screening is approved', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);
    app(TransitionPublishable::class)($screening, PublishingTransition::Submit, $editor);

    app(TransitionPublishable::class)($screening->fresh(), PublishingTransition::Approve, userWithPermissions(Permission::ProgrammePublish));

    Notification::assertSentTo($editor, PublishableApproved::class);
});

it('emails the submitter the reason when their screening is rejected', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);
    app(TransitionPublishable::class)($screening, PublishingTransition::Submit, $editor);

    app(TransitionPublishable::class)($screening->fresh(), PublishingTransition::Reject, userWithPermissions(Permission::ProgrammePublish), 'Wrong date');

    Notification::assertSentTo($editor, PublishableRejected::class, fn (PublishableRejected $notification) => $notification->reason === 'Wrong date');
});

it('does not email a publisher about approving their own submission', function () {
    $screening = Screening::factory()->draft()->create();
    $publisher = userWithPermissions(Permission::ProgrammeEdit, Permission::ProgrammePublish);
    app(TransitionPublishable::class)($screening, PublishingTransition::Submit, $publisher);

    app(TransitionPublishable::class)($screening->fresh(), PublishingTransition::Approve, $publisher);

    Notification::assertNotSentTo($publisher, PublishableApproved::class);
});
