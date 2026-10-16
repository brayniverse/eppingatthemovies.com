<?php

use App\Actions\TransitionScreening;
use App\Enums\Permission;
use App\Enums\ScreeningStatus;
use App\Enums\ScreeningTransition;
use App\Models\Screening;
use App\Notifications\ScreeningApproved;
use App\Notifications\ScreeningRejected;
use App\Notifications\ScreeningSubmitted;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    Notification::fake();
});

it('moves the screening to the new status and records who did it', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);

    app(TransitionScreening::class)($screening, ScreeningTransition::Submit, $editor, 'Ready to go');

    expect($screening->fresh()->status)->toBe(ScreeningStatus::InReview);

    $this->assertDatabaseHas('screening_reviews', [
        'screening_id' => $screening->id,
        'user_id' => $editor->id,
        'transition' => 'submit',
        'from_status' => 'draft',
        'to_status' => 'in_review',
        'comment' => 'Ready to go',
    ]);
});

it('refuses to submit a draft that is missing details', function () {
    $screening = Screening::factory()->bareDraft()->create();

    expect(fn () => app(TransitionScreening::class)($screening, ScreeningTransition::Submit, userWithPermissions(Permission::ProgrammeEdit)))
        ->toThrow(ValidationException::class, 'Add a date and time, a venue and an adult price first.');

    expect($screening->fresh()->status)->toBe(ScreeningStatus::Draft);
    $this->assertDatabaseCount('screening_reviews', 0);
});

it('allows sending an incomplete screening back to draft', function () {
    $screening = Screening::factory()->bareDraft()->inReview()->create();

    app(TransitionScreening::class)($screening, ScreeningTransition::Withdraw, userWithPermissions(Permission::ProgrammeEdit));

    expect($screening->fresh()->status)->toBe(ScreeningStatus::Draft);
});

it('requires a comment to reject', function () {
    $screening = Screening::factory()->inReview()->create();

    expect(fn () => app(TransitionScreening::class)($screening, ScreeningTransition::Reject, userWithPermissions(Permission::ProgrammePublish), ' '))
        ->toThrow(ValidationException::class, 'Explain why so the submitter knows what to change.');
});

it('emails other publishers when a screening is submitted', function () {
    $publisher = userWithPermissions(Permission::ProgrammePublish);
    $submittingPublisher = userWithPermissions(Permission::ProgrammeEdit, Permission::ProgrammePublish);
    $editor = userWithPermissions(Permission::ProgrammeEdit);

    app(TransitionScreening::class)(Screening::factory()->draft()->create(), ScreeningTransition::Submit, $submittingPublisher);

    Notification::assertSentTo($publisher, ScreeningSubmitted::class);
    Notification::assertNotSentTo([$submittingPublisher, $editor], ScreeningSubmitted::class);
});

it('emails the submitter when their screening is approved', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);
    app(TransitionScreening::class)($screening, ScreeningTransition::Submit, $editor);

    app(TransitionScreening::class)($screening->fresh(), ScreeningTransition::Approve, userWithPermissions(Permission::ProgrammePublish));

    Notification::assertSentTo($editor, ScreeningApproved::class);
});

it('emails the submitter the reason when their screening is rejected', function () {
    $screening = Screening::factory()->draft()->create();
    $editor = userWithPermissions(Permission::ProgrammeEdit);
    app(TransitionScreening::class)($screening, ScreeningTransition::Submit, $editor);

    app(TransitionScreening::class)($screening->fresh(), ScreeningTransition::Reject, userWithPermissions(Permission::ProgrammePublish), 'Wrong date');

    Notification::assertSentTo($editor, ScreeningRejected::class, fn (ScreeningRejected $notification) => $notification->reason === 'Wrong date');
});

it('does not email a publisher about approving their own submission', function () {
    $screening = Screening::factory()->draft()->create();
    $publisher = userWithPermissions(Permission::ProgrammeEdit, Permission::ProgrammePublish);
    app(TransitionScreening::class)($screening, ScreeningTransition::Submit, $publisher);

    app(TransitionScreening::class)($screening->fresh(), ScreeningTransition::Approve, $publisher);

    Notification::assertNotSentTo($publisher, ScreeningApproved::class);
});
