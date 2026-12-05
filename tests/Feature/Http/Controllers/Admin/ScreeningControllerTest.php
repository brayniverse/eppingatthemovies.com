<?php

use App\Enums\EventbriteSyncStatus;
use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Support\Facades\Http;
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

describe('create', function () {
    it('starts with the default adult price and the only active venue', function () {
        Venue::query()->delete();
        $venue = Venue::factory()->create(['name' => 'Town Hall', 'capacity' => 70]);
        Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->get(route('admin.programme.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/programme/create')
                ->where('defaults', ['adult_price' => '7.00', 'venue_id' => $venue->id])
                ->where('venues', [['id' => $venue->id, 'name' => 'Town Hall', 'capacity' => 70]]));
    });

    it('leaves the venue unchosen when there is more than one', function () {
        Venue::query()->delete();
        Venue::factory()->count(2)->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->get(route('admin.programme.create'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('defaults.venue_id', null)
                ->has('venues', 2));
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

    it('opens doors 30 minutes before the film unless told otherwise', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington', 'doors_open_minutes_before' => ''])
            ->assertSessionHasNoErrors();

        expect(Screening::sole()->doors_open_minutes_before)->toBe(30);
    });

    it('stores the price note and live accompaniment', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), [
                'title' => 'The General',
                'doors_open_minutes_before' => '45',
                'price_note' => 'Includes a mince pie',
                'accompaniment' => 'Neil Brand',
            ])
            ->assertSessionHasNoErrors();

        expect(Screening::sole())
            ->doors_open_minutes_before->toBe(45)
            ->price_note->toBe('Includes a mince pie')
            ->accompaniment->toBe('Neil Brand');
    });

    it('rejects doors opening more than four hours early', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington', 'doors_open_minutes_before' => '241'])
            ->assertSessionHasErrors(['doors_open_minutes_before' => 'The doors open minutes before field must not be greater than 240.']);
    });

    it('rejects an archived venue', function () {
        $venue = Venue::factory()->archived()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington', 'venue_id' => $venue->id])
            ->assertSessionHasErrors(['venue_id' => 'Choose an active venue.']);
    });

    it('rejects a child price of zero', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->post(route('admin.programme.store'), ['title' => 'Paddington', 'child_price' => '0'])
            ->assertSessionHasErrors(['child_price' => 'Leave the child price blank if there are no child tickets.']);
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

    it('links to the public page once the screening is public', function () {
        $screening = Screening::factory()->withTitle('Jaws')->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.show', $screening))
            ->assertInertia(fn (Assert $page) => $page->where('screening.public_url', route('films.show', 'jaws')));
    });

    it('has no public link while the screening is a draft', function () {
        $screening = Screening::factory()->draft()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.show', $screening))
            ->assertInertia(fn (Assert $page) => $page->where('screening.public_url', null));
    });

    it('shows deleted users in the history as a deleted user', function () {
        $screening = Screening::factory()->inReview()->create();
        $screening->reviews()->create(['user_id' => null, 'transition' => 'submit', 'from_status' => 'draft', 'to_status' => 'in_review']);

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.show', $screening))
            ->assertInertia(fn (Assert $page) => $page->where('history.0.user', 'Deleted user'));
    });

    it('shows the state of the Eventbrite sync', function () {
        fakeEventbrite();
        $screening = Screening::factory()->onEventbrite()->create([
            'eventbrite_sync_status' => EventbriteSyncStatus::Failed,
            'eventbrite_sync_error' => 'The venue is invalid.',
            'eventbrite_tickets_sold' => 30,
        ]);

        $this->actingAs(userWithPermissions(Permission::ProgrammeView))
            ->get(route('admin.programme.show', $screening))
            ->assertInertia(fn (Assert $page) => $page
                ->where('eventbrite.url', 'https://www.eventbrite.co.uk/e/film-tickets-1001')
                ->where('eventbrite.sync_status_label', 'Sync failed')
                ->where('eventbrite.sync_error', 'The venue is invalid.')
                ->where('eventbrite.dashboard_url', 'https://www.eventbrite.co.uk/myevent?eid=1001')
                ->where('eventbrite.tickets_sold', 30)
                ->where('eventbrite.can_sync', true));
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

    it('refuses a capacity below the tickets already sold', function () {
        fakeEventbrite(['GET events/1001/ticket_classes/' => ['ticket_classes' => [['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 45]]]]);
        $screening = Screening::factory()->onEventbrite()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammePublish))
            ->put(route('admin.programme.update', $screening), [
                ...$screening->only(['title', 'venue_id']),
                'starts_at' => $screening->starts_at->format('Y-m-d\TH:i'),
                'adult_price' => '7',
                'capacity' => '40',
            ])
            ->assertSessionHasErrors(['capacity' => "45 tickets have already been sold, so the capacity can't be lower than that."]);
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

    it('deletes the Eventbrite event of a draft with no sales', function () {
        fakeEventbrite([
            'GET events/1001/ticket_classes/' => ['ticket_classes' => [['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 0]]],
            'DELETE events/1001/' => ['deleted' => true],
        ]);
        $screening = Screening::factory()->draft()->onEventbrite()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->delete(route('admin.programme.destroy', $screening))
            ->assertRedirect(route('admin.programme.index'));

        $this->assertSoftDeleted($screening);
        expect(sentToEventbrite('DELETE', 'events/1001/'))->toHaveCount(1);
    });

    it('keeps a draft whose Eventbrite event has sales', function () {
        fakeEventbrite(['GET events/1001/ticket_classes/' => ['ticket_classes' => [['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 2]]]]);
        $screening = Screening::factory()->draft()->onEventbrite()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->delete(route('admin.programme.destroy', $screening))
            ->assertSessionHasErrors(['delete' => 'This screening has ticket sales on Eventbrite. Refund them on Eventbrite before deleting it.']);

        $this->assertNotSoftDeleted($screening);
    });

    it('deletes a draft whose Eventbrite event is already gone', function () {
        fakeEventbrite(['GET events/1001/ticket_classes/' => Http::response(['error' => 'NOT_FOUND'], 404)]);
        $screening = Screening::factory()->draft()->onEventbrite()->create();

        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->delete(route('admin.programme.destroy', $screening))
            ->assertRedirect(route('admin.programme.index'));

        $this->assertSoftDeleted($screening);
    });
});
