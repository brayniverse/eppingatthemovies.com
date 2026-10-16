<?php

use App\Enums\Permission;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Support\Facades\Gate;

test('venues.manage can create, update, archive and restore venues', function (string $ability) {
    expect(userWithPermissions(Permission::VenuesManage)->can($ability, Venue::factory()->create()))->toBeTrue();
})->with(['update', 'delete', 'restore']);

test('users without venues.manage get a 404 for every venue ability', function (string $ability) {
    $response = Gate::forUser(userWithPermissions(Permission::ProgrammeEdit))->inspect($ability, Venue::factory()->create());

    expect($response->status())->toBe(404);
})->with(['update', 'delete', 'restore', 'forceDelete']);

test('a venue no screening has used can be permanently deleted', function () {
    expect(userWithPermissions(Permission::VenuesManage)->can('forceDelete', Venue::factory()->create()))->toBeTrue();
});

test('a venue used by a screening cannot be permanently deleted, even if the screening was deleted', function () {
    $venue = Venue::factory()->create();
    Screening::factory()->for($venue)->create()->delete();

    $response = Gate::forUser(userWithPermissions(Permission::VenuesManage))->inspect('forceDelete', $venue);

    expect($response->denied())->toBeTrue()
        ->and($response->status())->toBeNull();
});
