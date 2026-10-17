<?php

use App\Enums\Permission;
use App\Models\User;
use App\Notifications\UserInvited;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

describe('index', function () {
    it('lists users filtered by the search term', function () {
        User::factory()->create(['name' => 'Ada Lovelace']);
        User::factory()->create(['name' => 'Grace Hopper']);

        $this->actingAs(userWithPermissions(Permission::UsersView))
            ->get(route('admin.users.index', ['search' => 'Ada']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/users/index')
                ->has('users.data', 1)
                ->where('users.data.0.name', 'Ada Lovelace')
                ->where('canCreate', false));
    });

    it('returns 404 to users without a users permission', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.users.index'))
            ->assertNotFound();
    });
});

describe('store', function () {
    it('creates an unverified user without a password and assigns roles', function () {
        $role = roleWithPermissions(Permission::ProgrammeView);
        $actor = userWithPermissions(Permission::UsersManage, Permission::ProgrammeView);

        $this->actingAs($actor)
            ->post(route('admin.users.store'), [
                'name' => 'Ada Lovelace',
                'email' => 'ada@example.com',
                'phone' => '07700 900000',
                'roles' => [$role->id],
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::firstWhere('email', 'ada@example.com');

        expect($user->password)->toBeNull()
            ->and($user->email_verified_at)->toBeNull()
            ->and($user->phone)->toBe('07700 900000')
            ->and($user->hasRole($role))->toBeTrue();
    });

    it('sends an invite when asked', function () {
        Notification::fake();

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->post(route('admin.users.store'), ['name' => 'Ada', 'email' => 'ada@example.com', 'send_invite' => '1'])
            ->assertSessionHasNoErrors();

        Notification::assertSentTo(User::firstWhere('email', 'ada@example.com'), UserInvited::class);
    });

    it('does not send an invite by default', function () {
        Notification::fake();

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->post(route('admin.users.store'), ['name' => 'Ada', 'email' => 'ada@example.com']);

        Notification::assertNothingSent();
    });

    it('returns 403 to users who can only view users', function () {
        $this->actingAs(userWithPermissions(Permission::UsersView))
            ->post(route('admin.users.store'), ['name' => 'Ada', 'email' => 'ada@example.com'])
            ->assertForbidden();
    });

    it('rejects an email that is already taken', function () {
        $existing = User::factory()->create();

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->post(route('admin.users.store'), ['name' => 'Ada', 'email' => $existing->email])
            ->assertSessionHasErrors(['email' => 'The email has already been taken.']);
    });

    it('rejects assigning a role with permissions the actor does not hold', function () {
        $role = roleWithPermissions(Permission::ProgrammePublish);

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->post(route('admin.users.store'), ['name' => 'Ada', 'email' => 'ada@example.com', 'roles' => [$role->id]])
            ->assertSessionHasErrors(['roles' => "You cannot assign or remove the {$role->name} role because it has permissions you do not hold."]);

        $this->assertDatabaseMissing('users', ['email' => 'ada@example.com']);
    });
});

describe('update', function () {
    it('updates details and roles, and unverifies a changed email', function () {
        $user = User::factory()->create();
        $role = roleWithPermissions(Permission::ProgrammeView);

        $this->actingAs(userWithPermissions(Permission::UsersManage, Permission::ProgrammeView))
            ->put(route('admin.users.update', $user), [
                'name' => 'New Name',
                'email' => 'new@example.com',
                'roles' => [$role->id],
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        expect($user->name)->toBe('New Name')
            ->and($user->email_verified_at)->toBeNull()
            ->and($user->roles->pluck('id')->all())->toBe([$role->id]);
    });

    it('rejects removing a role with permissions the actor does not hold', function () {
        $role = roleWithPermissions(Permission::ProgrammePublish);
        $user = User::factory()->create()->assignRole($role);

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->put(route('admin.users.update', $user), ['name' => $user->name, 'email' => $user->email, 'roles' => []])
            ->assertSessionHasErrors('roles');

        expect($user->fresh()->hasRole($role))->toBeTrue();
    });

    it('keeps roles the actor cannot assign when they are left unchanged', function () {
        $role = roleWithPermissions(Permission::ProgrammePublish);
        $user = User::factory()->create()->assignRole($role);

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->put(route('admin.users.update', $user), ['name' => 'New Name', 'email' => $user->email, 'roles' => [$role->id]])
            ->assertSessionHasNoErrors();

        expect($user->fresh()->name)->toBe('New Name');
    });

    it('rejects removing the last role manager', function () {
        $role = roleWithPermissions(Permission::UsersManage, Permission::RolesManage);
        $actor = User::factory()->create()->assignRole($role);

        $this->actingAs($actor)
            ->put(route('admin.users.update', $actor), ['name' => $actor->name, 'email' => $actor->email, 'roles' => []])
            ->assertSessionHasErrors(['roles' => 'This change would leave nobody able to manage roles.']);

        expect($actor->fresh()->hasRole($role))->toBeTrue();
    });
});

describe('destroy', function () {
    it('permanently deletes the user', function () {
        $user = User::factory()->create();

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertModelMissing($user);
    });

    it('returns 403 when deleting your own account', function () {
        $actor = userWithPermissions(Permission::UsersManage);

        $this->actingAs($actor)
            ->delete(route('admin.users.destroy', $actor))
            ->assertForbidden();
    });

    it('rejects deleting the last role manager', function () {
        $manager = userWithPermissions(Permission::RolesManage);

        $this->actingAs(userWithPermissions(Permission::UsersManage))
            ->delete(route('admin.users.destroy', $manager))
            ->assertSessionHasErrors(['delete' => 'This change would leave nobody able to manage roles.']);

        $this->assertModelExists($manager);
    });
});
