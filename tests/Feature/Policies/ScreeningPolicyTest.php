<?php

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use App\Models\Screening;
use Illuminate\Support\Facades\Gate;

test('any programme permission can see the programme', function (Permission $permission) {
    expect(userWithPermissions($permission)->can('viewAny', Screening::class))->toBeTrue();
})->with([
    'programme.view' => Permission::ProgrammeView,
    'programme.edit' => Permission::ProgrammeEdit,
    'programme.publish' => Permission::ProgrammePublish,
]);

test('users without a programme permission get a 404 for every screening ability', function (string $ability) {
    $response = Gate::forUser(userWithPermissions(Permission::UsersManage))->inspect($ability, Screening::factory()->draft()->create());

    expect($response->status())->toBe(404);
})->with(['view', 'update', 'delete']);

test('programme.view gets a 403 for creating screenings', function () {
    $response = Gate::forUser(userWithPermissions(Permission::ProgrammeView))->inspect('create', Screening::class);

    expect($response->denied())->toBeTrue()
        ->and($response->status())->toBeNull();
});

test('who can edit a screening depends on its status', function (Permission $permission, PublishingStatus $status, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions($permission)->can('update', $screening))->toBe($allowed);
})->with([
    'editor, draft' => [Permission::ProgrammeEdit, PublishingStatus::Draft, true],
    'editor, in review' => [Permission::ProgrammeEdit, PublishingStatus::InReview, false],
    'editor, approved' => [Permission::ProgrammeEdit, PublishingStatus::Approved, false],
    'publisher, draft' => [Permission::ProgrammePublish, PublishingStatus::Draft, true],
    'publisher, in review' => [Permission::ProgrammePublish, PublishingStatus::InReview, true],
    'publisher, approved' => [Permission::ProgrammePublish, PublishingStatus::Approved, true],
    'publisher, cancelled' => [Permission::ProgrammePublish, PublishingStatus::Cancelled, true],
    'viewer, draft' => [Permission::ProgrammeView, PublishingStatus::Draft, false],
]);

test('only drafts can be deleted', function (PublishingStatus $status, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions(Permission::ProgrammeEdit)->can('delete', $screening))->toBe($allowed);
})->with([
    'draft' => [PublishingStatus::Draft, true],
    'in review' => [PublishingStatus::InReview, false],
    'approved' => [PublishingStatus::Approved, false],
]);

test('transitions are allowed only from their statuses and with their permissions', function (PublishingTransition $transition, PublishingStatus $status, Permission $permission, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions($permission)->can('transition', [$screening, $transition]))->toBe($allowed);
})->with([
    'editor submits a draft' => [PublishingTransition::Submit, PublishingStatus::Draft, Permission::ProgrammeEdit, true],
    'publisher cannot submit without edit' => [PublishingTransition::Submit, PublishingStatus::Draft, Permission::ProgrammePublish, false],
    'editor cannot approve' => [PublishingTransition::Approve, PublishingStatus::InReview, Permission::ProgrammeEdit, false],
    'publisher approves a submission' => [PublishingTransition::Approve, PublishingStatus::InReview, Permission::ProgrammePublish, true],
    'publisher self-approves a draft' => [PublishingTransition::Approve, PublishingStatus::Draft, Permission::ProgrammePublish, true],
    'publisher cannot approve twice' => [PublishingTransition::Approve, PublishingStatus::Approved, Permission::ProgrammePublish, false],
    'publisher rejects a submission' => [PublishingTransition::Reject, PublishingStatus::InReview, Permission::ProgrammePublish, true],
    'editor cannot reject' => [PublishingTransition::Reject, PublishingStatus::InReview, Permission::ProgrammeEdit, false],
    'editor withdraws a submission' => [PublishingTransition::Withdraw, PublishingStatus::InReview, Permission::ProgrammeEdit, true],
    'publisher withdraws a submission' => [PublishingTransition::Withdraw, PublishingStatus::InReview, Permission::ProgrammePublish, true],
    'publisher unpublishes' => [PublishingTransition::Unpublish, PublishingStatus::Approved, Permission::ProgrammePublish, true],
    'editor cannot unpublish' => [PublishingTransition::Unpublish, PublishingStatus::Approved, Permission::ProgrammeEdit, false],
    'publisher cancels' => [PublishingTransition::Cancel, PublishingStatus::Approved, Permission::ProgrammePublish, true],
    'publisher cannot cancel a draft' => [PublishingTransition::Cancel, PublishingStatus::Draft, Permission::ProgrammePublish, false],
    'publisher reinstates' => [PublishingTransition::Reinstate, PublishingStatus::Cancelled, Permission::ProgrammePublish, true],
    'viewer cannot submit' => [PublishingTransition::Submit, PublishingStatus::Draft, Permission::ProgrammeView, false],
]);
