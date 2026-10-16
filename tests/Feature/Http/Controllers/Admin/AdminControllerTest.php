<?php

use App\Enums\Permission;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('it returns 404 to users without access to any admin section', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.index'))
        ->assertNotFound();
});

test('it lists only the sections the user can access', function () {
    $this->actingAs(userWithPermissions(Permission::UsersView))
        ->get(route('admin.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/index')
            ->has('sections', 1)
            ->where('sections.0.key', 'users'));
});

test('it redirects guests to the login page', function () {
    $this->get(route('admin.index'))->assertRedirect(route('login'));
});
