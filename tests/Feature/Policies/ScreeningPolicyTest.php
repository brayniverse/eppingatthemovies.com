<?php

use App\Enums\Permission;
use App\Enums\ScreeningStatus;
use App\Enums\ScreeningTransition;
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

test('who can edit a screening depends on its status', function (Permission $permission, ScreeningStatus $status, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions($permission)->can('update', $screening))->toBe($allowed);
})->with([
    'editor, draft' => [Permission::ProgrammeEdit, ScreeningStatus::Draft, true],
    'editor, in review' => [Permission::ProgrammeEdit, ScreeningStatus::InReview, false],
    'editor, approved' => [Permission::ProgrammeEdit, ScreeningStatus::Approved, false],
    'publisher, draft' => [Permission::ProgrammePublish, ScreeningStatus::Draft, true],
    'publisher, in review' => [Permission::ProgrammePublish, ScreeningStatus::InReview, true],
    'publisher, approved' => [Permission::ProgrammePublish, ScreeningStatus::Approved, true],
    'publisher, cancelled' => [Permission::ProgrammePublish, ScreeningStatus::Cancelled, true],
    'viewer, draft' => [Permission::ProgrammeView, ScreeningStatus::Draft, false],
]);

test('only drafts can be deleted', function (ScreeningStatus $status, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions(Permission::ProgrammeEdit)->can('delete', $screening))->toBe($allowed);
})->with([
    'draft' => [ScreeningStatus::Draft, true],
    'in review' => [ScreeningStatus::InReview, false],
    'approved' => [ScreeningStatus::Approved, false],
]);

test('transitions are allowed only from their statuses and with their permissions', function (ScreeningTransition $transition, ScreeningStatus $status, Permission $permission, bool $allowed) {
    $screening = Screening::factory()->create(['status' => $status]);

    expect(userWithPermissions($permission)->can('transition', [$screening, $transition]))->toBe($allowed);
})->with([
    'editor submits a draft' => [ScreeningTransition::Submit, ScreeningStatus::Draft, Permission::ProgrammeEdit, true],
    'publisher cannot submit without edit' => [ScreeningTransition::Submit, ScreeningStatus::Draft, Permission::ProgrammePublish, false],
    'editor cannot approve' => [ScreeningTransition::Approve, ScreeningStatus::InReview, Permission::ProgrammeEdit, false],
    'publisher approves a submission' => [ScreeningTransition::Approve, ScreeningStatus::InReview, Permission::ProgrammePublish, true],
    'publisher self-approves a draft' => [ScreeningTransition::Approve, ScreeningStatus::Draft, Permission::ProgrammePublish, true],
    'publisher cannot approve twice' => [ScreeningTransition::Approve, ScreeningStatus::Approved, Permission::ProgrammePublish, false],
    'publisher rejects a submission' => [ScreeningTransition::Reject, ScreeningStatus::InReview, Permission::ProgrammePublish, true],
    'editor cannot reject' => [ScreeningTransition::Reject, ScreeningStatus::InReview, Permission::ProgrammeEdit, false],
    'editor withdraws a submission' => [ScreeningTransition::Withdraw, ScreeningStatus::InReview, Permission::ProgrammeEdit, true],
    'publisher withdraws a submission' => [ScreeningTransition::Withdraw, ScreeningStatus::InReview, Permission::ProgrammePublish, true],
    'publisher unpublishes' => [ScreeningTransition::Unpublish, ScreeningStatus::Approved, Permission::ProgrammePublish, true],
    'editor cannot unpublish' => [ScreeningTransition::Unpublish, ScreeningStatus::Approved, Permission::ProgrammeEdit, false],
    'publisher cancels' => [ScreeningTransition::Cancel, ScreeningStatus::Approved, Permission::ProgrammePublish, true],
    'publisher cannot cancel a draft' => [ScreeningTransition::Cancel, ScreeningStatus::Draft, Permission::ProgrammePublish, false],
    'publisher reinstates' => [ScreeningTransition::Reinstate, ScreeningStatus::Cancelled, Permission::ProgrammePublish, true],
    'viewer cannot submit' => [ScreeningTransition::Submit, ScreeningStatus::Draft, Permission::ProgrammeView, false],
]);
