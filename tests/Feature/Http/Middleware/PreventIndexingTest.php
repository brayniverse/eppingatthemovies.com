<?php

use App\Models\User;

it('lets search engines index public pages', function () {
    $this->get(route('home'))->assertHeaderMissing('X-Robots-Tag');
});

it('keeps pages for signed-out visitors out of search results', function (string $route) {
    $this->get(route($route))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
})->with(['login', 'register', 'password.request']);

it('keeps account and admin pages out of search results', function (string $route) {
    $this->actingAs(User::factory()->create())
        ->get(route($route))
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
})->with(['dashboard', 'profile.edit', 'admin.index']);
