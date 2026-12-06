<?php

use App\Enums\Permission as PermissionName;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\NoPendingMigrations;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->artisan('permissions:sync');
    Role::findByName('admin')->revokePermissionTo(PermissionName::NewsletterManage->value);
});

test('it grants the admin role every permission after migrating up', function (object $event) {
    event($event);

    expect(Role::findByName('admin')->permissions)->toHaveCount(count(PermissionName::cases()));
})->with([
    'migrations ran' => fn () => new MigrationsEnded('up'),
    'nothing to migrate' => fn () => new NoPendingMigrations('up'),
]);

test('it leaves the admin role alone after rolling back', function () {
    event(new MigrationsEnded('down'));

    expect(Role::findByName('admin')->hasPermissionTo(PermissionName::NewsletterManage->value))->toBeFalse();
});
