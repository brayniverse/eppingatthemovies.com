<?php

use App\Enums\Permission;
use App\Enums\VolunteerRoleIcon;
use App\Models\VolunteerRole;
use Inertia\Testing\AssertableInertia as Assert;

it('lists the volunteer roles seeded from the old homepage', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->get(route('admin.volunteer-roles.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/volunteer-roles/index')
            ->has('volunteerRoles', 6)
            ->where('volunteerRoles.0.title', 'Projection & sound'));
});

it('returns 404 to users without content.manage', function () {
    $this->actingAs(userWithPermissions(Permission::UsersManage))
        ->get(route('admin.volunteer-roles.index'))
        ->assertNotFound();
});

it('adds a volunteer role with skills split by line and an optional admin role', function () {
    $permissionRole = roleWithPermissions(Permission::ProgrammeEdit);

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.volunteer-roles.store'), [
            'title' => 'Usher',
            'icon' => 'door-open',
            'skills' => "Friendly\n\n  Good with a torch  \n",
            'role_id' => $permissionRole->id,
            'is_visible' => '1',
        ])
        ->assertRedirect(route('admin.volunteer-roles.index'));

    $role = VolunteerRole::firstWhere('title', 'Usher');

    expect($role->skills)->toBe(['Friendly', 'Good with a torch'])
        ->and($role->icon)->toBe(VolunteerRoleIcon::DoorOpen)
        ->and($role->permissionRole->is($permissionRole))->toBeTrue()
        ->and($role->is_visible)->toBeTrue()
        ->and($role->is_accepting_applications)->toBeFalse();
});

it('rejects an icon outside the fixed set', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.volunteer-roles.store'), ['title' => 'Usher', 'icon' => 'skull'])
        ->assertSessionHasErrors(['icon' => 'The selected icon is invalid.']);
});
