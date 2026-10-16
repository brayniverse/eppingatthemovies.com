<?php

use App\Enums\Permission;
use Illuminate\Support\Facades\Http;

it('returns TMDB search results', function () {
    Http::fake(['api.themoviedb.org/3/search/movie*' => Http::response([
        'results' => [['id' => 1, 'title' => 'Paddington', 'release_date' => '2014-11-28', 'poster_path' => null]],
    ])]);

    $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
        ->getJson(route('admin.programme.films.index', ['query' => 'paddington']))
        ->assertOk()
        ->assertJsonPath('results.0.title', 'Paddington');
});

it('returns 404 when TMDB does not know the film', function () {
    Http::fake(['api.themoviedb.org/3/movie/*' => Http::response([], 404)]);

    $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
        ->getJson(route('admin.programme.films.show', 999))
        ->assertNotFound();
});

it('returns 403 to users who can only view the programme', function () {
    Http::fake();

    $this->actingAs(userWithPermissions(Permission::ProgrammeView))
        ->getJson(route('admin.programme.films.index', ['query' => 'paddington']))
        ->assertForbidden();

    Http::assertNothingSent();
});
