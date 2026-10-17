<?php

use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerRole;

it('adds an existing user to a role by email', function () {
    $volunteerRole = VolunteerRole::factory()->create();
    $user = User::factory()->create();

    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.volunteers.members.store', $volunteerRole), ['email' => $user->email])
        ->assertSessionHasNoErrors();

    expect($volunteerRole->members()->whereKey($user->id)->exists())->toBeTrue();
});

it('rejects an email nobody has', function () {
    $this->actingAs(userWithPermissions(Permission::VolunteersManage))
        ->post(route('admin.volunteers.members.store', VolunteerRole::factory()->create()), ['email' => 'nobody@example.com'])
        ->assertSessionHasErrors(['email' => 'Nobody has that email address. Add them as a user first.']);
});

it('removes the linked role unless another of their volunteer roles still gives it', function () {
    $permissionRole = roleWithPermissions(Permission::ProgrammeView);
    $committee = VolunteerRole::factory()->create(['role_id' => $permissionRole->id]);
    $projection = VolunteerRole::factory()->create(['role_id' => $permissionRole->id]);
    $user = User::factory()->create()->assignRole($permissionRole);
    $committee->members()->attach($user);
    $projection->members()->attach($user);
    $actor = userWithPermissions(Permission::VolunteersManage, Permission::ProgrammeView);

    $this->actingAs($actor)->delete(route('admin.volunteers.members.destroy', [$committee, $user]))->assertSessionHasNoErrors();
    expect($user->fresh()->hasRole($permissionRole))->toBeTrue();

    $this->actingAs($actor)->delete(route('admin.volunteers.members.destroy', [$projection, $user]))->assertSessionHasNoErrors();
    expect($user->fresh()->hasRole($permissionRole))->toBeFalse()
        ->and($user->volunteerRoles()->count())->toBe(0);
});

it('refuses to remove someone if that would leave nobody able to manage roles', function () {
    $permissionRole = roleWithPermissions(Permission::RolesManage, Permission::VolunteersManage);
    $volunteerRole = VolunteerRole::factory()->create(['role_id' => $permissionRole->id]);
    $actor = User::factory()->create()->assignRole($permissionRole);
    $volunteerRole->members()->attach($actor);

    $this->actingAs($actor)
        ->delete(route('admin.volunteers.members.destroy', [$volunteerRole, $actor]))
        ->assertSessionHasErrors(['member' => 'This change would leave nobody able to manage roles.']);

    expect($volunteerRole->members()->whereKey($actor->id)->exists())->toBeTrue();
});

it('returns 404 to users without volunteers.manage', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->get(route('admin.volunteers.index'))
        ->assertNotFound();
});
