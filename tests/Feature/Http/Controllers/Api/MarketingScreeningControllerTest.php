<?php

use App\Models\Screening;
use App\Models\Venue;

beforeEach(function () {
    config(['services.marketing.token' => 'marketing-token']);
});

describe('authentication', function () {
    it('returns 401 without the token', function (?string $token) {
        $screening = Screening::factory()->create();

        $this->withToken((string) $token)
            ->getJson(route('api.marketing.screenings.show', $screening->id))
            ->assertUnauthorized();
    })->with(['no token' => [null], 'wrong token' => ['guess']]);

    it('returns 401 to every request while no token is configured', function () {
        config(['services.marketing.token' => null]);

        $this->withToken('')
            ->getJson(route('api.marketing.screenings.index'))
            ->assertUnauthorized();
    });
});

describe('index', function () {
    it('lists upcoming screenings in any status except cancelled, soonest first', function () {
        Screening::factory()->draft()->create(['title' => 'Later draft', 'starts_at' => now()->addMonths(2)]);
        Screening::factory()->create(['title' => 'Sooner film', 'starts_at' => now()->addMonth()]);
        Screening::factory()->cancelled()->create();
        Screening::factory()->past()->create();
        Screening::factory()->bareDraft()->create();

        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.index'))
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.title', 'Sooner film')
            ->assertJsonPath('data.1.title', 'Later draft');
    });
});

describe('show', function () {
    it('returns a draft by its ID with everything written out for display', function () {
        $venue = Venue::where('name', 'Epping Hall')->sole();
        $screening = Screening::factory()->for($venue)->draft()->create([
            'title' => 'The General',
            'director' => 'Buster Keaton',
            'year' => 1926,
            'runtime' => 79,
            'certificate' => 'U',
            'synopsis' => 'A train engineer chases his stolen locomotive.',
            'cast' => ['Buster Keaton', 'Marion Mack'],
            'accompaniment' => 'Neil Brand',
            'starts_at' => '2027-07-08 18:30:00',
            'doors_open_minutes_before' => 45,
            'adult_price' => 1000,
            'child_price' => 450,
            'price_note' => 'Includes an ice cream',
            'poster_url' => 'https://image.tmdb.org/poster.jpg',
            'backdrop_url' => 'https://image.tmdb.org/backdrop.jpg',
        ]);

        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.show', $screening->id))
            ->assertOk()
            ->assertExactJson(['data' => [
                'id' => $screening->id,
                'slug' => null,
                'status' => 'draft',
                'title' => 'The General',
                'director' => 'Buster Keaton',
                'year' => 1926,
                'runtime' => 79,
                'certificate' => 'U',
                'synopsis' => 'A train engineer chases his stolen locomotive.',
                'cast' => ['Buster Keaton', 'Marion Mack'],
                'accompaniment' => 'Neil Brand',
                'dateLong' => 'Thursday 8 July',
                'dateShort' => ['day' => 'Thu', 'num' => '8', 'mon' => 'Jul'],
                'doorsTime' => '6:45pm',
                'filmTime' => '7:30pm',
                'venue' => 'Epping Hall',
                'address' => "St John's Road, Epping, CM16 5JU",
                'price' => '£10 · £4.50 child',
                'priceNote' => 'Includes an ice cream',
                'posterUrl' => 'https://image.tmdb.org/poster.jpg',
                'backdropUrl' => 'https://image.tmdb.org/backdrop.jpg',
                'eventbriteUrl' => null,
                'filmUrl' => null,
            ]]);
    });

    it('returns null for the details a bare draft does not have yet', function () {
        $screening = Screening::factory()->bareDraft()->create(['title' => 'Paddington']);

        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.show', $screening->id))
            ->assertOk()
            ->assertJsonPath('data.dateLong', null)
            ->assertJsonPath('data.doorsTime', null)
            ->assertJsonPath('data.venue', null)
            ->assertJsonPath('data.price', null)
            ->assertJsonPath('data.priceNote', 'No booking fee');
    });

    it('returns a published screening by its slug, with its public page and an adult-only price', function () {
        Screening::factory()->withoutChildPrice()->onEventbrite()->create(['title' => 'Jaws', 'adult_price' => 700]);

        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.show', 'jaws'))
            ->assertOk()
            ->assertJsonPath('data.price', '£7')
            ->assertJsonPath('data.filmUrl', route('films.show', 'jaws'))
            ->assertJsonPath('data.eventbriteUrl', 'https://www.eventbrite.co.uk/e/film-tickets-1001');
    });

    it('prefers a slug over an ID, so a film titled with a number is found', function () {
        $film = Screening::factory()->create(['title' => '1917']);
        Screening::factory()->draft()->create(['id' => 1917]);

        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.show', '1917'))
            ->assertOk()
            ->assertJsonPath('data.id', $film->id);
    });

    it('returns 404 for a screening that does not exist', function () {
        $this->withToken('marketing-token')
            ->getJson(route('api.marketing.screenings.show', 'missing'))
            ->assertNotFound();
    });
});
