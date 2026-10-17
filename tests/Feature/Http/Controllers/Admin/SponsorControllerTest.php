<?php

use App\Enums\Permission;
use App\Models\Sponsor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
});

it('lists the sponsors seeded from the old homepage, in order', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->get(route('admin.sponsors.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/sponsors/index')
            ->where('sponsors.0.name', 'Hammond and Smith')
            ->where('sponsors.2.name', 'Epping Town Council'));
});

it('returns 404 to users without content.manage', function () {
    $this->actingAs(userWithPermissions(Permission::PostsPublish))
        ->get(route('admin.sponsors.index'))
        ->assertNotFound();
});

it('adds a sponsor with a resized logo at the end of the list', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.sponsors.store'), [
            'name' => 'Epping Bakery',
            'website_url' => 'https://example.com',
            'is_visible' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 1200, 400),
        ])
        ->assertRedirect(route('admin.sponsors.index'));

    $sponsor = Sponsor::firstWhere('name', 'Epping Bakery');

    expect($sponsor->position)->toBe(Sponsor::max('position'))
        ->and($sponsor->is_visible)->toBeTrue()
        ->and(getimagesizefromstring(Storage::disk('public')->get($sponsor->logo_path))[0])->toBe(600);
});

it('rejects a website that is not http or https', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.sponsors.store'), ['name' => 'Odd', 'website_url' => 'javascript:alert(1)'])
        ->assertSessionHasErrors(['website_url' => 'The website url field must be a valid URL.']);
});

it('hides a sponsor when the visibility box is unticked', function () {
    $sponsor = Sponsor::factory()->create();

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->put(route('admin.sponsors.update', $sponsor), ['name' => $sponsor->name])
        ->assertSessionHasNoErrors();

    expect($sponsor->fresh()->is_visible)->toBeFalse();
});

it('swaps places with the neighbour when moved', function () {
    [$first, $second] = Sponsor::ordered()->take(2)->get();

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.sponsors.move', $second), ['direction' => 'up']);

    expect(Sponsor::ordered()->first()->is($second))->toBeTrue()
        ->and(Sponsor::ordered()->skip(1)->first()->is($first))->toBeTrue();
});

it('does nothing when moving the first sponsor up', function () {
    $first = Sponsor::ordered()->first();
    $position = $first->position;

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->post(route('admin.sponsors.move', $first), ['direction' => 'up']);

    expect($first->fresh()->position)->toBe($position);
});

it('deletes the sponsor and their logo', function () {
    Storage::disk('public')->put('sponsors/logo.webp', 'logo');
    $sponsor = Sponsor::factory()->create(['logo_path' => 'sponsors/logo.webp']);

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->delete(route('admin.sponsors.destroy', $sponsor))
        ->assertRedirect(route('admin.sponsors.index'));

    $this->assertModelMissing($sponsor);
    Storage::disk('public')->assertMissing('sponsors/logo.webp');
});
