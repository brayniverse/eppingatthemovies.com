<?php

use App\Enums\Permission;
use App\Models\Screening;
use App\Models\Venue;
use Inertia\Testing\AssertableInertia as Assert;

describe('index', function () {
    it('lists active venues by default', function () {
        Venue::factory()->create(['name' => 'Town Hall']);
        Venue::factory()->archived()->create(['name' => 'Old Barn']);

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->get(route('admin.venues.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/venues/index')
                ->has('venues', 2)
                ->where('venues.0.name', 'Epping Hall')
                ->where('venues.1.name', 'Town Hall'));
    });

    it('lists only archived venues when requested', function () {
        Venue::factory()->create(['name' => 'Town Hall']);
        Venue::factory()->archived()->create(['name' => 'Old Barn']);

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->get(route('admin.venues.index', ['archived' => 1]))
            ->assertInertia(fn (Assert $page) => $page
                ->has('venues', 1)
                ->where('venues.0.name', 'Old Barn'));
    });

    it('returns 404 to users without venues.manage', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->get(route('admin.venues.index'))
            ->assertNotFound();
    });
});

describe('store', function () {
    it('creates a venue', function () {
        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.store'), [
                'name' => 'Town Hall',
                'address' => "High Street\nCM16 4BL",
                'capacity' => '80',
                'notes' => 'Key from reception',
            ])
            ->assertRedirect(route('admin.venues.index'));

        $this->assertDatabaseHas('venues', ['name' => 'Town Hall', 'capacity' => 80, 'notes' => 'Key from reception']);
    });

    it('rejects a duplicate name, including an archived venue', function () {
        Venue::factory()->archived()->create(['name' => 'Town Hall']);

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.store'), ['name' => 'Town Hall', 'address' => 'High Street'])
            ->assertSessionHasErrors(['name' => 'The name has already been taken.']);
    });

    it('requires an address', function () {
        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.store'), ['name' => 'Town Hall'])
            ->assertSessionHasErrors(['address' => 'The address field is required.']);
    });

    it('requires a capacity', function () {
        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.store'), ['name' => 'Town Hall', 'address' => 'High Street'])
            ->assertSessionHasErrors(['capacity' => 'The capacity field is required.']);
    });

    it('requires a capacity of at least one', function () {
        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.store'), ['name' => 'Town Hall', 'address' => 'High Street', 'capacity' => '0'])
            ->assertSessionHasErrors(['capacity' => 'The capacity field must be at least 1.']);
    });
});

describe('update', function () {
    it('updates an archived venue', function () {
        $venue = Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->put(route('admin.venues.update', $venue), ['name' => 'Renamed', 'address' => 'Somewhere', 'capacity' => 80])
            ->assertRedirect(route('admin.venues.index', ['archived' => 1]));

        expect($venue->fresh()->name)->toBe('Renamed');
    });

    it('allows keeping the same name', function () {
        $venue = Venue::factory()->create(['name' => 'Town Hall']);

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->put(route('admin.venues.update', $venue), ['name' => 'Town Hall', 'address' => 'Somewhere', 'capacity' => 80])
            ->assertSessionHasNoErrors();
    });
});

describe('destroy', function () {
    it('archives the venue but keeps it on its screenings', function () {
        $venue = Venue::factory()->create();
        $screening = Screening::factory()->for($venue)->create();

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->delete(route('admin.venues.destroy', $venue))
            ->assertRedirect(route('admin.venues.index'));

        $this->assertSoftDeleted($venue);
        expect($screening->fresh()->venue->is($venue))->toBeTrue();
    });
});

describe('restore', function () {
    it('restores an archived venue', function () {
        $venue = Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->post(route('admin.venues.restore', $venue))
            ->assertRedirect(route('admin.venues.index'));

        $this->assertNotSoftDeleted($venue);
    });
});

describe('forceDestroy', function () {
    it('permanently deletes an unused venue', function () {
        $venue = Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->delete(route('admin.venues.force-destroy', $venue))
            ->assertRedirect(route('admin.venues.index', ['archived' => 1]));

        $this->assertModelMissing($venue);
    });

    it('returns 403 for a venue that has been used', function () {
        $venue = Venue::factory()->create();
        Screening::factory()->for($venue)->create();

        $this->actingAs(userWithPermissions(Permission::VenuesManage))
            ->delete(route('admin.venues.force-destroy', $venue))
            ->assertForbidden();

        $this->assertModelExists($venue);
    });
});
