<?php

use App\Enums\ApplicationStatus;
use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use App\Notifications\UserInvited;
use App\Notifications\VolunteerApplicationApproved;
use App\Notifications\VolunteerApplicationDeclined;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Notification::fake();
});

it('lists pending applications oldest first', function () {
    VolunteerApplication::factory()->create(['name' => 'Newer', 'created_at' => now()]);
    VolunteerApplication::factory()->create(['name' => 'Older', 'created_at' => now()->subDay()]);
    VolunteerApplication::factory()->declined()->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->get(route('admin.applications.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/applications/index')
            ->has('applications.data', 2)
            ->where('applications.data.0.name', 'Older'));
});

it('returns 404 to users without volunteers.manage', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->get(route('admin.applications.show', VolunteerApplication::factory()->create()))
        ->assertNotFound();
});

it('approves: adds the applicant to the role, gives the linked role, invites and emails them', function () {
    $permissionRole = roleWithPermissions(Permission::ProgrammeEdit);
    $volunteerRole = VolunteerRole::factory()->create(['role_id' => $permissionRole->id]);
    $applicant = User::factory()->withoutPassword()->create();
    $application = VolunteerApplication::factory()->for($volunteerRole)->for($applicant)->create();
    $reviewer = userWithPermissions(Permission::VolunteersManage, Permission::ProgrammeEdit);

    $this->actingAs($reviewer)
        ->post(route('admin.applications.approve', $application), ['message' => 'See you Friday'])
        ->assertRedirect(route('admin.applications.index'));

    expect($application->fresh())
        ->status->toBe(ApplicationStatus::Approved)
        ->decision_message->toBe('See you Friday')
        ->decided_by->toBe($reviewer->id);
    expect($volunteerRole->members()->whereKey($applicant->id)->exists())->toBeTrue()
        ->and($applicant->fresh()->hasRole($permissionRole))->toBeTrue();
    Notification::assertSentTo($applicant, VolunteerApplicationApproved::class);
    Notification::assertSentTo($applicant, UserInvited::class);
});

it('does not invite applicants who already have a password', function () {
    $application = VolunteerApplication::factory()->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.applications.approve', $application));

    Notification::assertNotSentTo($application->user, UserInvited::class);
});

it('refuses to approve when the linked role has permissions the reviewer does not hold', function () {
    $volunteerRole = VolunteerRole::factory()->create(['role_id' => roleWithPermissions(Permission::UsersManage)->id]);
    $application = VolunteerApplication::factory()->for($volunteerRole)->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.applications.approve', $application))
        ->assertSessionHasErrors('decision');

    expect($application->fresh()->status)->toBe(ApplicationStatus::Pending)
        ->and($volunteerRole->members()->count())->toBe(0);
});

it('declines with a message for the applicant', function () {
    $application = VolunteerApplication::factory()->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.applications.decline', $application), ['message' => 'We are full for now'])
        ->assertRedirect(route('admin.applications.index'));

    expect($application->fresh()->status)->toBe(ApplicationStatus::Declined);
    Notification::assertSentTo($application->user, VolunteerApplicationDeclined::class, fn ($notification) => $notification->application->decision_message === 'We are full for now');
});

it('refuses to decide an application twice', function () {
    $application = VolunteerApplication::factory()->declined()->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.applications.approve', $application))
        ->assertSessionHasErrors(['decision' => 'This application has already been declined.']);
});
