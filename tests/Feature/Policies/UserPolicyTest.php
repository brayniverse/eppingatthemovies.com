<?php

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('users.view and users.manage can see the users section', function (Permission $permission) {
    expect(userWithPermissions($permission)->can('viewAny', User::class))->toBeTrue();
})->with([
    'users.view' => Permission::UsersView,
    'users.manage' => Permission::UsersManage,
]);

test('users without a users permission get a 404 for the users section', function () {
    $response = Gate::forUser(userWithPermissions(Permission::ProgrammeView))->inspect('viewAny', User::class);

    expect($response->status())->toBe(404);
});

test('users.manage can create, update and delete other users', function (string $ability) {
    $actor = userWithPermissions(Permission::UsersManage);

    expect($actor->can($ability, User::factory()->create()))->toBeTrue();
})->with(['update', 'delete']);

test('users.view gets a 403 for managing users', function (string $ability) {
    $response = Gate::forUser(userWithPermissions(Permission::UsersView))->inspect($ability, User::factory()->create());

    expect($response->status())->toBeNull()
        ->and($response->denied())->toBeTrue();
})->with(['update', 'delete']);

test('users without a users permission get a 404 for managing users', function () {
    $response = Gate::forUser(userWithPermissions(Permission::ProgrammeView))->inspect('update', User::factory()->create());

    expect($response->status())->toBe(404);
});

test('users.manage cannot delete their own account', function () {
    $actor = userWithPermissions(Permission::UsersManage);

    expect($actor->can('delete', $actor))->toBeFalse();
});

test('users.manage can invite users who have not set a password', function () {
    expect(userWithPermissions(Permission::UsersManage)->can('invite', User::factory()->withoutPassword()->create()))->toBeTrue();
});

test('nobody can invite a user who has already set a password', function () {
    $response = Gate::forUser(userWithPermissions(Permission::UsersManage))->inspect('invite', User::factory()->create());

    expect($response->denied())->toBeTrue()
        ->and($response->status())->toBeNull();
});
