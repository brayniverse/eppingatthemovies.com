<?php

use App\Http\Controllers\FilmController;
use App\Models\Screening;
use App\Models\Venue;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-10-17 12:00:00');
    $this->venue = Venue::factory()->create(['name' => 'Epping Town Hall', 'address' => '323 High Street, Epping']);
});

describe('upcoming', function () {
    it('lists every announced screening still to come, soonest first', function () {
        Screening::factory()->for($this->venue)->create(['title' => 'Alien', 'starts_at' => '2026-12-05 19:30:00']);
        Screening::factory()->for($this->venue)->cancelled()->create(['title' => 'Jaws', 'starts_at' => '2026-11-14 19:30:00']);
        Screening::factory()->for($this->venue)->past()->create();
        Screening::factory()->for($this->venue)->hidden()->create(['starts_at' => '2026-11-20 19:30:00']);
        Screening::factory()->for($this->venue)->draft()->create(['starts_at' => '2026-11-21 19:30:00']);

        $this->get(route('whats-on'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('whats-on')
                ->has('films', 2)
                ->where('films.0.title', 'Jaws')
                ->where('films.0.month', 'November 2026')
                ->where('films.1.title', 'Alien'));
    });
});

describe('index', function () {
    it('lists the films we have shown, most recent first', function () {
        Screening::factory()->for($this->venue)->create(['title' => 'Jaws', 'starts_at' => '2026-08-14 19:30:00']);
        Screening::factory()->for($this->venue)->create(['title' => 'Alien', 'starts_at' => '2026-09-11 19:30:00']);
        Screening::factory()->for($this->venue)->create(['starts_at' => '2026-11-14 19:30:00']);

        $this->get(route('films.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('films/index')
                ->has('films.data', 2)
                ->where('films.data.0.title', 'Alien')
                ->where('films.data.1.title', 'Jaws'));
    });

    it('leaves out cancelled screenings, which were never shown', function () {
        Screening::factory()->for($this->venue)->cancelled()->past()->create();

        $this->get(route('films.index'))
            ->assertInertia(fn (Assert $page) => $page->has('films.data', 0));
    });

    it('pages the archive 24 films at a time', function () {
        Screening::factory()->for($this->venue)->past()->count(25)->create();

        $this->get(route('films.index', ['page' => 2]))
            ->assertInertia(fn (Assert $page) => $page->has('films.data', 1));
    });
});

describe('show', function () {
    it('shows an upcoming screening with its date and venue in the title', function () {
        Screening::factory()->for($this->venue)->onEventbrite()->create([
            'title' => 'Jaws',
            'year' => 1975,
            'starts_at' => '2026-11-14 19:30:00',
            'synopsis' => 'A shark terrorises a seaside town.',
            'adult_price' => 750,
            'child_price' => 400,
        ]);

        $this->get(route('films.show', 'jaws'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('films/show')
                ->where('film.title', 'Jaws')
                ->where('film.isPast', false)
                ->where('film.adultPrice', '£7.50')
                ->where('seo.title', 'Jaws (1975) — Sat 14 Nov at Epping Town Hall')
                ->where('seo.description', 'A shark terrorises a seaside town. Tickets £7.50 adults, £4 children.')
                ->where('upcomingFilms', []));
    });

    it('shows when doors open, the price note and any live accompaniment', function () {
        Screening::factory()->for($this->venue)->create([
            'title' => 'The General',
            'starts_at' => '2027-01-07 19:30:00',
            'doors_open_minutes_before' => 45,
            'accompaniment' => 'Neil Brand',
        ]);

        $this->get(route('films.show', 'the-general'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('film.doorsTime', '6:45pm')
                ->where('film.priceNote', 'No booking fee')
                ->where('film.accompaniment', 'Neil Brand'));
    });

    it('describes the screening as an event search engines can list', function () {
        Screening::factory()->for($this->venue)->onEventbrite()->create([
            'title' => 'Jaws',
            'year' => 1975,
            'director' => 'Steven Spielberg',
            'starts_at' => '2026-11-14 19:30:00',
            'adult_price' => 700,
            'child_price' => null,
        ]);

        $this->get(route('films.show', 'jaws'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.jsonLd.@type', 'ScreeningEvent')
                ->where('seo.jsonLd.startDate', '2026-11-14T19:30:00+00:00')
                ->where('seo.jsonLd.eventStatus', 'https://schema.org/EventScheduled')
                ->where('seo.jsonLd.location.name', 'Epping Town Hall')
                ->where('seo.jsonLd.offers', [[
                    '@type' => 'Offer',
                    'name' => 'Adult',
                    'price' => '7.00',
                    'priceCurrency' => 'GBP',
                    'url' => 'https://www.eventbrite.co.uk/e/film-tickets-1001',
                    'availability' => 'https://schema.org/InStock',
                ]])
                ->where('seo.jsonLd.workPresented.director.name', 'Steven Spielberg'));
    });

    it('keeps a past screening online and points to what is on next', function () {
        Screening::factory()->for($this->venue)->create([
            'title' => 'Jaws',
            'year' => 1975,
            'starts_at' => '2026-09-12 19:30:00',
        ]);
        Screening::factory()->for($this->venue)->create(['title' => 'Alien', 'starts_at' => '2026-11-14 19:30:00']);

        $this->get(route('films.show', 'jaws'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('film.isPast', true)
                ->where('seo.title', 'Jaws (1975) at Epping Town Hall')
                ->has('upcomingFilms', 1)
                ->where('upcomingFilms.0.title', 'Alien'));
    });

    it('marks a cancelled screening as cancelled without offering tickets', function () {
        Screening::factory()->for($this->venue)->cancelled()->onEventbrite()->create([
            'title' => 'Jaws',
            'starts_at' => '2026-11-14 19:30:00',
        ]);

        $this->get(route('films.show', 'jaws'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('film.cancelled', true)
                ->where('seo.jsonLd.eventStatus', 'https://schema.org/EventCancelled')
                ->missing('seo.jsonLd.offers'));
    });

    it('returns 404 for screenings that are not public', function (string $state) {
        Screening::factory()->for($this->venue)->{$state}()->create(['title' => 'Jaws', 'slug' => 'jaws']);

        $this->get(route('films.show', 'jaws'))->assertNotFound();
    })->with(['draft', 'inReview', 'hidden']);

    it('returns 404 for deleted screenings', function () {
        Screening::factory()->for($this->venue)->create(['title' => 'Jaws'])->delete();

        $this->get(route('films.show', 'jaws'))->assertNotFound();
    });
});

it('shows pence only when a price has some', function (int $pence, string $formatted) {
    expect(FilmController::formatPrice($pence))->toBe($formatted);
})->with([
    [700, '£7'],
    [750, '£7.50'],
    [1205, '£12.05'],
]);
