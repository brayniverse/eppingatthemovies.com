<?php

use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;

test('a volunteer role with no members or applications can be deleted', function () {
    expect(userWithPermissions(Permission::ContentManage)->can('delete', VolunteerRole::factory()->create()))->toBeTrue();
});

test('a volunteer role with members cannot be deleted', function () {
    $role = VolunteerRole::factory()->create();
    $role->members()->attach(User::factory()->create());

    expect(userWithPermissions(Permission::ContentManage)->can('delete', $role))->toBeFalse();
});

test('a volunteer role with applications cannot be deleted', function () {
    $role = VolunteerRole::factory()->create();
    VolunteerApplication::factory()->for($role)->declined()->create();

    expect(userWithPermissions(Permission::ContentManage)->can('delete', $role))->toBeFalse();
});
