<?php

use App\Enums\Permission as PermissionName;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('it creates every permission in the enum and grants them all to the admin role', function () {
    $this->artisan('permissions:sync')->assertSuccessful();

    expect(Permission::pluck('name')->sort()->values()->all())
        ->toBe(collect(PermissionName::cases())->pluck('value')->sort()->values()->all());

    expect(Role::findByName('admin')->permissions)->toHaveCount(count(PermissionName::cases()));
});

test('it removes permissions that are no longer in the enum', function () {
    Permission::create(['name' => 'posts.delete']);

    $this->artisan('permissions:sync')->assertSuccessful();

    $this->assertDatabaseMissing('permissions', ['name' => 'posts.delete']);
});

test('it does not duplicate permissions when run again', function () {
    $this->artisan('permissions:sync');
    $this->artisan('permissions:sync');

    expect(Permission::count())->toBe(count(PermissionName::cases()));
});

test('it leaves other roles permissions untouched', function () {
    $this->artisan('permissions:sync');
    $role = Role::create(['name' => 'programmer'])->givePermissionTo(PermissionName::ProgrammeEdit->value);

    $this->artisan('permissions:sync');

    expect($role->fresh()->permissions->pluck('name')->all())->toBe([PermissionName::ProgrammeEdit->value]);
});
