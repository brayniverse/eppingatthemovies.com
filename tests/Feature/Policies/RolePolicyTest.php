<?php

use App\Enums\Permission;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

test('roles.manage can see, create, update and delete roles', function () {
    $actor = userWithPermissions(Permission::RolesManage);
    $role = roleWithPermissions();

    expect($actor->can('viewAny', Role::class))->toBeTrue()
        ->and($actor->can('create', Role::class))->toBeTrue()
        ->and($actor->can('update', $role))->toBeTrue()
        ->and($actor->can('delete', $role))->toBeTrue();
});

test('users without roles.manage get a 404 for every role ability', function (string $ability) {
    $response = Gate::forUser(userWithPermissions(Permission::UsersManage))->inspect($ability, roleWithPermissions());

    expect($response->status())->toBe(404);
})->with(['update', 'delete']);

test('the admin role cannot be updated or deleted', function (string $ability) {
    $actor = userWithPermissions(Permission::RolesManage);

    expect($actor->can($ability, Role::findOrCreate('admin')))->toBeFalse();
})->with(['update', 'delete']);
