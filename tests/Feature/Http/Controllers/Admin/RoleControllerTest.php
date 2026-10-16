<?php

use App\Enums\Permission;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Role;

describe('index', function () {
    it('lists roles with their counts', function () {
        $this->actingAs(userWithPermissions(Permission::RolesManage))
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/roles/index')
                ->where('roles', fn ($roles) => collect($roles)->contains(fn ($role) => $role['users_count'] === 1 && $role['permissions_count'] === 1)));
    });

    it('returns 404 to users without roles.manage', function () {
        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->get(route('admin.roles.index'))
            ->assertNotFound();
    });
});

describe('store', function () {
    it('creates a role with the chosen permissions', function () {
        $this->actingAs(userWithPermissions(Permission::RolesManage, Permission::ProgrammeEdit))
            ->post(route('admin.roles.store'), ['name' => 'Programmer', 'permissions' => [Permission::ProgrammeEdit->value]])
            ->assertRedirect(route('admin.roles.index'));

        expect(Role::findByName('Programmer')->hasPermissionTo(Permission::ProgrammeEdit->value))->toBeTrue();
    });

    it('rejects granting permissions the actor does not hold', function () {
        $this->actingAs(userWithPermissions(Permission::RolesManage))
            ->post(route('admin.roles.store'), ['name' => 'Publisher', 'permissions' => [Permission::ProgrammePublish->value]])
            ->assertSessionHasErrors(['permissions' => 'You cannot grant or revoke permissions you do not hold.']);

        $this->assertDatabaseMissing('roles', ['name' => 'Publisher']);
    });

    it('rejects an unknown permission', function () {
        $this->actingAs(userWithPermissions(Permission::RolesManage))
            ->post(route('admin.roles.store'), ['name' => 'Odd', 'permissions' => ['posts.delete']])
            ->assertSessionHasErrors('permissions.0');
    });
});

describe('update', function () {
    it('renames a role and updates its permissions', function () {
        $role = roleWithPermissions(Permission::ProgrammeView);

        $this->actingAs(userWithPermissions(Permission::RolesManage, Permission::ProgrammeView, Permission::ProgrammeEdit))
            ->put(route('admin.roles.update', $role), ['name' => 'Programmer', 'permissions' => [Permission::ProgrammeEdit->value]])
            ->assertRedirect(route('admin.roles.index'));

        $role->refresh();

        expect($role->name)->toBe('Programmer')
            ->and($role->permissions->pluck('name')->all())->toBe([Permission::ProgrammeEdit->value]);
    });

    it('rejects removing roles.manage from the only role that grants it', function () {
        $role = roleWithPermissions(Permission::RolesManage);
        $actor = User::factory()->create()->assignRole($role);

        $this->actingAs($actor)
            ->put(route('admin.roles.update', $role), ['name' => $role->name, 'permissions' => []])
            ->assertSessionHasErrors(['permissions' => 'This change would leave nobody able to manage roles.']);

        expect($role->fresh()->hasPermissionTo(Permission::RolesManage->value))->toBeTrue();
    });

    it('returns 403 for the admin role', function () {
        $this->actingAs(userWithPermissions(Permission::RolesManage))
            ->put(route('admin.roles.update', Role::findOrCreate('admin')), ['name' => 'admin', 'permissions' => []])
            ->assertForbidden();
    });
});

describe('destroy', function () {
    it('deletes the role', function () {
        $role = roleWithPermissions(Permission::ProgrammeView);

        $this->actingAs(userWithPermissions(Permission::RolesManage))
            ->delete(route('admin.roles.destroy', $role))
            ->assertRedirect(route('admin.roles.index'));

        $this->assertModelMissing($role);
    });

    it('rejects deleting the only role that grants roles.manage to anyone', function () {
        $role = roleWithPermissions(Permission::RolesManage);
        $actor = User::factory()->create()->assignRole($role);

        $this->actingAs($actor)
            ->delete(route('admin.roles.destroy', $role))
            ->assertSessionHasErrors(['delete' => 'This change would leave nobody able to manage roles.']);

        $this->assertModelExists($role);
    });
});
