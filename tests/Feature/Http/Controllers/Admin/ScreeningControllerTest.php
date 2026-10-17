<?php

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Models\Venue;
use Inertia\Testing\AssertableInertia as Assert;

describe('index', function () {
    it('lists upcoming screenings, including undated drafts, and filters by status', function () {
        Screening::factory()->draft()->bareDraft()->create(['title' => 'Undated draft']);
        Screening::factory()->create(['title' => 'Approved film']);
        Screening::factory()->past()->draft()->create(['title' => 'Past draft']);

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.index', ['status' => 'draft']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/programme/index')
                ->has('screenings.data', 1)
                ->where('screenings.data.0.title', 'Undated draft'));
    });

    it('lists past screenings when requested', function () {
        Screening::factory()->create();
        Screening::factory()->past()->create(['title' => 'Last month']);

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.index', ['when' => 'past']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('screenings.data', 1)
                ->where('screenings.data.0.title', 'Last month'));
    });

    it('returns 404 to users without a programme permission', function () {
        $this->actingAs(userWithPermissions(Permission::UsersView))
            ->get(route('admin.programme.index'))
            ->assertNotFound();
    });
});

describe('store', function () {
    it('creates a draft with only a title', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington'])
            ->assertRedirect();

        expect(Screening::sole())
            ->title->toBe('Paddington')
            ->status->toBe(PublishingStatus::Draft);
    });

    it('stores UK times in UTC, prices in pence and cast as a list', function () {
        $venue = Venue::factory()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), [
                'title' => 'Paddington',
                'starts_at' => '2027-07-02T19:30',
                'visible_after' => '2027-01-15T09:00',
                'venue_id' => $venue->id,
                'adult_price' => '7.50',
                'child_price' => '3',
                'cast' => 'Ben Whishaw, Hugh Bonneville , ',
            ])
            ->assertSessionHasNoErrors();

        $screening = Screening::sole();

        expect($screening->starts_at->toDateTimeString())->toBe('2027-07-02 18:30:00')
            ->and($screening->visible_after->toDateTimeString())->toBe('2027-01-15 09:00:00')
            ->and($screening->adult_price)->toBe(750)
            ->and($screening->child_price)->toBe(300)
            ->and($screening->cast)->toBe(['Ben Whishaw', 'Hugh Bonneville']);
    });

    it('rejects an archived venue', function () {
        $venue = Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington', 'venue_id' => $venue->id])
            ->assertSessionHasErrors(['venue_id' => 'Choose an active venue.']);
    });

    it('returns 403 to users who can only view the programme', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->post(route('admin.programme.store'), ['title' => 'Paddington'])
            ->assertForbidden();
    });
});

describe('show', function () {
    it('offers only the transitions the user can make', function () {
        $screening = Screening::factory()->inReview()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
            ->get(route('admin.programme.show', $screening))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/programme/show')
                ->where('transitions', fn ($transitions) => collect($transitions)->pluck('value')->all() === ['approve', 'reject', 'withdraw']));
    });

    it('shows deleted users in the history as a deleted user', function () {
        $screening = Screening::factory()->inReview()->create();
        $screening->reviews()->create(['user_id' => null, 'transition' => 'submit', 'from_status' => 'draft', 'to_status' => 'in_review']);

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.show', $screening))
            ->assertInertia(fn (Assert $page) => $page->where('history.0.user', 'Deleted user'));
    });
});

describe('update', function () {
    it('keeps an approved screening complete', function () {
        $screening = Screening::factory()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
            ->put(route('admin.programme.update', $screening), ['title' => 'Renamed', 'starts_at' => null])
            ->assertSessionHasErrors(['starts_at', 'venue_id', 'adult_price']);
    });

    it('keeps a screening at its archived venue', function () {
        $venue = Venue::factory()->create();
        $screening = Screening::factory()->for($venue)->draft()->create();
        $venue->delete();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->put(route('admin.programme.update', $screening), ['title' => 'Renamed', 'venue_id' => $venue->id])
            ->assertSessionHasNoErrors();

        expect($screening->fresh()->title)->toBe('Renamed');
    });

    it('returns 403 when an editor edits a screening in review', function () {
        $screening = Screening::factory()->inReview()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->put(route('admin.programme.update', $screening), ['title' => 'Renamed'])
            ->assertForbidden();
    });

    it('does not change the status', function () {
        $screening = Screening::factory()->draft()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->put(route('admin.programme.update', $screening), ['title' => 'Renamed', 'status' => 'approved'])
            ->assertSessionHasNoErrors();

        expect($screening->fresh()->status)->toBe(PublishingStatus::Draft);
    });
});

describe('destroy', function () {
    it('soft deletes a draft', function () {
        $screening = Screening::factory()->draft()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->delete(route('admin.programme.destroy', $screening))
            ->assertRedirect(route('admin.programme.index'));

        $this->assertSoftDeleted($screening);
    });

    it('returns 403 for an approved screening', function () {
        $screening = Screening::factory()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->delete(route('admin.programme.destroy', $screening))
            ->assertForbidden();
    });
});
