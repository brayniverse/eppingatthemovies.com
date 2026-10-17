<?php

use App\Enums\PublishingStatus;
use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\Venue;
use App\Models\VolunteerRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage renders the welcome component', function () {
    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page->component('welcome'));
});

test('homepage passes null nextFilm when there are no screenings', function () {
    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm', null)
            ->where('upcomingFilms', [])
        );
});

test('homepage shows the next upcoming visible screening as nextFilm', function () {
    Screening::factory()->create([
        'title' => 'Blue Moon',
        'starts_at' => now()->addDays(7),
        'visible_after' => null,
    ]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm.title', 'Blue Moon')
            ->where('nextFilm.slug', 'blue-moon')
        );
});

test('homepage does not include screenings with a future visible_after', function () {
    Screening::factory()->create([
        'title' => 'Hidden Film',
        'starts_at' => now()->addDays(7),
        'visible_after' => now()->addDays(3),
    ]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm', null)
        );
});

test('homepage does not include past screenings', function () {
    Screening::factory()->past()->create(['title' => 'Past Film']);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm', null)
        );
});

test('homepage separates the next screening from upcoming films', function () {
    Screening::factory()->create(['title' => 'First Film', 'starts_at' => now()->addDays(1), 'visible_after' => null]);
    Screening::factory()->create(['title' => 'Second Film', 'starts_at' => now()->addDays(2), 'visible_after' => null]);
    Screening::factory()->create(['title' => 'Third Film', 'starts_at' => now()->addDays(3), 'visible_after' => null]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm.title', 'First Film')
            ->has('upcomingFilms', 2)
            ->where('upcomingFilms.0.title', 'Second Film')
        );
});

test('homepage caps upcomingFilms at 5', function () {
    foreach (range(1, 7) as $i) {
        Screening::factory()->create([
            'starts_at' => now()->addDays($i),
            'visible_after' => null,
        ]);
    }

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->has('nextFilm')
            ->has('upcomingFilms', 5)
        );
});

test('homepage screening data includes eventbriteUrl as null when not set', function () {
    Screening::factory()->create(['starts_at' => now()->addDays(7), 'visible_after' => null]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->where('nextFilm.eventbriteUrl', null)
        );
});

test('homepage screening data includes eventbriteUrl when set', function () {
    Screening::factory()->create([
        'starts_at' => now()->addDays(7),
        'visible_after' => null,
        'eventbrite_url' => 'https://www.eventbrite.co.uk/e/test-event-123',
        'eventbrite_event_id' => '123',
    ]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->where('nextFilm.eventbriteUrl', 'https://www.eventbrite.co.uk/e/test-event-123')
            ->where('nextFilm.eventbriteEventId', '123')
        );
});

test('homepage screening data says when tickets are running out', function () {
    Screening::factory()->create([
        'starts_at' => now()->addDays(7),
        'visible_after' => null,
        'capacity' => 100,
        'eventbrite_tickets_sold' => 100,
    ]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->where('nextFilm.availability', 'sold_out')
        );
});

test('homepage screening data includes required fields', function () {
    Screening::factory()->create([
        'title' => 'Test Film',
        'starts_at' => now()->addDays(7)->setTime(19, 30, 0),
        'venue_id' => Venue::factory()->create([
            'name' => 'Epping Community Centre',
            'address' => "St John's Road\nCM16 5DN",
            'notes' => 'Key is under the mat',
        ]),
        'adult_price' => 700,
        'child_price' => 500,
        'visible_after' => null,
    ]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->component('welcome')
            ->where('nextFilm.title', 'Test Film')
            ->where('nextFilm.location', 'Epping Community Centre')
            ->where('nextFilm.address', "St John's Road\nCM16 5DN")
            ->missing('nextFilm.notes')
            ->where('nextFilm.adultPrice', '£7')
            ->where('nextFilm.childPrice', '£5')
            ->has('nextFilm.dateShort')
            ->has('nextFilm.time')
        );
});

test('homepage does not include screenings that are not approved', function (PublishingStatus $status) {
    Screening::factory()->create(['status' => $status, 'starts_at' => now()->addDays(7)]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page->where('nextFilm', null));
})->with([
    'draft' => PublishingStatus::Draft,
    'in review' => PublishingStatus::InReview,
]);

test('homepage marks cancelled screenings', function () {
    Screening::factory()->cancelled()->create(['starts_at' => now()->addDays(7)]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page->where('nextFilm.cancelled', true));
});

test('homepage shows screening times in UK time', function () {
    $this->travelTo('2027-06-01 12:00:00');
    Screening::factory()->create(['starts_at' => '2027-07-02 18:30:00']);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->where('nextFilm.time', '19:30')
            ->where('nextFilm.doorsTime', '19:00'));
});

test('homepage shows the three latest published posts', function () {
    Post::factory()->count(4)->sequence(fn ($sequence) => ['created_at' => now()->subDays($sequence->index)])->create();
    Post::factory()->draft()->create();

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page->has('latestPosts', 3));
});

test('homepage shows only visible volunteer roles and sponsors, in order', function () {
    VolunteerRole::query()->update(['is_visible' => false]);
    Sponsor::query()->delete();
    VolunteerRole::factory()->create(['title' => 'Usher']);
    Sponsor::factory()->create(['name' => 'Second', 'position' => 2]);
    Sponsor::factory()->create(['name' => 'First', 'position' => 1]);
    Sponsor::factory()->hidden()->create(['position' => 3]);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page
            ->has('volunteerRoles', 1)
            ->where('volunteerRoles.0.title', 'Usher')
            ->has('sponsors', 2)
            ->where('sponsors.0.name', 'First'));
});

test('pages share the app url so canonical links are absolute', function () {
    config(['app.url' => 'https://eppingatthemovies.com/']);

    $this->get(route('home'))
        ->assertInertia(fn ($page) => $page->where('appUrl', 'https://eppingatthemovies.com'));
});
