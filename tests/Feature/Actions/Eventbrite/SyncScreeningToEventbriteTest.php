<?php

use App\Actions\Eventbrite\SyncScreeningToEventbrite;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Support\Facades\Http;

/**
 * Responses for an Eventbrite organisation where creating event 1001 succeeds.
 *
 * @return array<string, mixed>
 */
function newEventResponses(): array
{
    return [
        'POST organizations/42/venues/' => ['id' => '501'],
        'POST organizations/42/events/' => ['id' => '1001', 'url' => 'https://www.eventbrite.co.uk/e/paddington-tickets-1001', 'status' => 'draft'],
        'GET events/1001/structured_content/edit/' => Http::response(['error' => 'NOT_FOUND'], 404),
        'POST events/1001/structured_content/1/' => [],
        'GET events/1001/ticket_classes/' => ['ticket_classes' => []],
        'POST events/1001/ticket_classes/' => Http::sequence()->push(['id' => '2001'])->push(['id' => '2002']),
        'POST events/1001/publish/' => ['published' => true],
    ];
}

/**
 * Responses for an existing event 1001 with Adult and Child ticket classes.
 *
 * @param  array<string, mixed>  $event
 * @param  list<array<string, mixed>>|null  $ticketClasses
 * @return array<string, mixed>
 */
function existingEventResponses(array $event = [], ?array $ticketClasses = null): array
{
    $event = ['id' => '1001', 'url' => 'https://www.eventbrite.co.uk/e/film-tickets-1001', 'status' => 'live', ...$event];

    return [
        'GET events/1001/' => $event,
        'POST events/1001/' => $event,
        'POST venues/501/' => [],
        'GET events/1001/structured_content/edit/' => ['page_version_number' => '3'],
        'POST events/1001/structured_content/4/' => [],
        'GET events/1001/ticket_classes/' => ['ticket_classes' => $ticketClasses ?? [
            ['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 0],
            ['id' => '2002', 'name' => 'Child', 'quantity_sold' => 0],
        ]],
        'POST events/1001/ticket_classes/2001/' => [],
        'POST events/1001/ticket_classes/2002/' => [],
    ];
}

function linkedVenue(): Venue
{
    return Venue::factory()->create(['eventbrite_venue_id' => '501']);
}

it('creates, describes and publishes an event for an approved screening', function () {
    fakeEventbrite(newEventResponses());
    $venue = Venue::factory()->create(['name' => 'Town Hall', 'address' => "High Street\nEpping\nCM16 4BL", 'capacity' => 120]);
    $screening = Screening::factory()->for($venue)->create([
        'title' => 'Paddington',
        'starts_at' => '2027-03-01 19:30:00',
        'runtime' => 95,
        'director' => 'Paul King',
        'synopsis' => 'A bear arrives in London.',
        'accompaniment' => 'the Epping Brass Band',
    ]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'organizations/42/venues/')->sole()['venue'])->toBe([
        'name' => 'Town Hall',
        'address' => ['address_1' => 'High Street', 'city' => 'Epping', 'postal_code' => 'CM16 4BL', 'country' => 'GB'],
    ]);

    expect(sentToEventbrite('POST', 'organizations/42/events/')->sole()['event'])
        ->name->toBe(['html' => 'Paddington'])
        ->start->toBe(['timezone' => 'Europe/London', 'utc' => '2027-03-01T19:30:00Z'])
        ->end->toBe(['timezone' => 'Europe/London', 'utc' => '2027-03-01T21:35:00Z'])
        ->currency->toBe('GBP')
        ->venue_id->toBe('501')
        ->capacity->toBe(120);

    expect(sentToEventbrite('POST', 'events/1001/structured_content/1/')->sole()['modules'][0]['data']['body']['text'])
        ->toBe('<p>A bear arrives in London.</p><p>Directed by Paul King · 95 minutes</p><p>With live accompaniment by the Epping Brass Band</p><p>Doors open at 7:00pm</p><p>No booking fee</p>');

    expect(sentToEventbrite('POST', 'events/1001/ticket_classes/')->map(fn ($request) => $request['ticket_class'])->all())->toBe([
        ['name' => 'Adult', 'capacity' => 120, 'hidden' => false, 'sales_end' => '2027-03-01T19:30:00Z', 'free' => false, 'cost' => 'GBP,700', 'include_fee' => true],
        ['name' => 'Child', 'capacity' => 120, 'hidden' => false, 'sales_end' => '2027-03-01T19:30:00Z', 'free' => false, 'cost' => 'GBP,250', 'include_fee' => true],
    ]);

    expect(sentToEventbrite('POST', 'events/1001/publish/'))->toHaveCount(1);

    expect($screening->fresh())
        ->eventbrite_event_id->toBe('1001')
        ->eventbrite_url->toBe('https://www.eventbrite.co.uk/e/paddington-tickets-1001')
        ->eventbrite_ticket_classes->toBe(['adult' => '2001', 'child' => '2002'])
        ->eventbrite_published_at->not->toBeNull();
});

it('waits for the announce date before publishing a new event', function () {
    fakeEventbrite(newEventResponses());
    $screening = Screening::factory()->hidden()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/publish/'))->toBeEmpty()
        ->and($screening->fresh()->eventbrite_published_at)->toBeNull();
});

it('uses the screening capacity over the venue capacity', function () {
    fakeEventbrite(newEventResponses());
    $screening = Screening::factory()->create(['capacity' => 40]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'organizations/42/events/')->sole()['event']['capacity'])->toBe(40);
});

it('sells free tickets when the adult price is zero and skips child tickets without a price', function () {
    fakeEventbrite(newEventResponses());
    $screening = Screening::factory()->withoutChildPrice()->create(['adult_price' => 0]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/ticket_classes/')->sole()['ticket_class'])
        ->name->toBe('Adult')
        ->free->toBeTrue()
        ->not->toHaveKey('cost');
});

it('refuses to sync a screening without a capacity', function () {
    fakeEventbrite(newEventResponses());
    $screening = Screening::factory()->for(Venue::factory()->create(['capacity' => null]))->create();

    expect(fn () => app(SyncScreeningToEventbrite::class)($screening))
        ->toThrow(RuntimeException::class, 'Add a capacity to the screening or its venue.');
});

it('does nothing for a draft that has never been approved', function () {
    fakeEventbrite();
    $screening = Screening::factory()->draft()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    Http::assertNothingSent();
});

it('does not create events for screenings that are over', function () {
    fakeEventbrite();
    $screening = Screening::factory()->past()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    Http::assertNothingSent();
});

it('updates the existing event and ticket classes without publishing a live event again', function () {
    fakeEventbrite(existingEventResponses());
    $screening = Screening::factory()->for(linkedVenue())->onEventbrite()->create(['title' => 'Renamed', 'adult_price' => 800]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/')->sole()['event']['name'])->toBe(['html' => 'Renamed'])
        ->and(sentToEventbrite('POST', 'events/1001/ticket_classes/2001/')->sole()['ticket_class']['cost'])->toBe('GBP,800')
        ->and(sentToEventbrite('POST', 'organizations/42/events/'))->toBeEmpty()
        ->and(sentToEventbrite('POST', 'events/1001/publish/'))->toBeEmpty()
        ->and($screening->fresh()->eventbrite_published_at)->not->toBeNull();
});

it('hides the child ticket once the child price is removed', function () {
    fakeEventbrite(existingEventResponses());
    $screening = Screening::factory()->for(linkedVenue())->onEventbrite()->withoutChildPrice()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/ticket_classes/2002/')->sole()['ticket_class'])
        ->hidden->toBeTrue()
        ->not->toHaveKey('cost');
});

it('adopts the ticket classes of an event set up by hand', function (array $ticketClasses, array $expected) {
    fakeEventbrite([
        ...existingEventResponses(ticketClasses: $ticketClasses),
        'POST events/1001/ticket_classes/' => ['id' => '2009'],
        'POST events/1001/ticket_classes/3001/' => [],
        'POST events/1001/ticket_classes/3002/' => [],
    ]);
    $screening = Screening::factory()->for(linkedVenue())->onEventbrite()->create(['eventbrite_ticket_classes' => null]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect($screening->fresh()->eventbrite_ticket_classes)->toBe($expected);
})->with([
    'matched by name' => [
        [['id' => '3001', 'name' => 'child', 'quantity_sold' => 0], ['id' => '3002', 'name' => 'Adult ', 'quantity_sold' => 0]],
        ['adult' => '3002', 'child' => '3001'],
    ],
    'a single ticket as the adult ticket' => [
        [['id' => '3001', 'name' => 'General admission', 'quantity_sold' => 0]],
        ['adult' => '3001', 'child' => '2009'],
    ],
]);

it('uploads the backdrop as the event image only when it changes', function () {
    fakeEventbrite([
        ...existingEventResponses(),
        'GET https://image.tmdb.org/t/p/w1280/new.jpg' => Http::response('jpeg-bytes'),
        'GET media/upload/' => ['upload_url' => 'https://upload.example.com/', 'upload_data' => ['key' => 'abc'], 'file_parameter_name' => 'file', 'upload_token' => 'token-1'],
        'POST https://upload.example.com/' => Http::response('', 204),
        'POST media/upload/' => ['id' => '7001'],
    ]);
    $screening = Screening::factory()->for(linkedVenue())->onEventbrite()->create([
        'backdrop_url' => 'https://image.tmdb.org/t/p/w1280/new.jpg',
        'eventbrite_logo_id' => '7000',
        'eventbrite_logo_source' => 'https://image.tmdb.org/t/p/w1280/old.jpg',
    ]);

    app(SyncScreeningToEventbrite::class)($screening);
    app(SyncScreeningToEventbrite::class)($screening->fresh());

    expect(sentToEventbrite('POST', 'media/upload/')->sole()['upload_token'])->toBe('token-1')
        ->and(sentToEventbrite('POST', 'events/1001/')->map(fn ($request) => $request['event']['logo_id'])->all())->toBe(['7001', '7001']);
});

it('cancels the event when the screening is cancelled', function () {
    fakeEventbrite([...existingEventResponses(), 'POST events/1001/cancel/' => ['canceled' => true]]);
    $screening = Screening::factory()->cancelled()->onEventbrite()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/cancel/'))->toHaveCount(1)
        ->and(sentToEventbrite('POST', 'events/1001/'))->toBeEmpty();
});

it('creates a new event for a reinstated screening whose event was cancelled', function () {
    fakeEventbrite([
        ...newEventResponses(),
        'GET events/999/' => ['id' => '999', 'status' => 'canceled'],
    ]);
    $screening = Screening::factory()->onEventbrite('999')->create();

    app(SyncScreeningToEventbrite::class)($screening);

    expect($screening->fresh())
        ->eventbrite_event_id->toBe('1001')
        ->eventbrite_ticket_classes->toBe(['adult' => '2001', 'child' => '2002']);
});

it('unpublishes the event of an unpublished screening with no sales', function () {
    fakeEventbrite([...existingEventResponses(), 'POST events/1001/unpublish/' => ['unpublished' => true]]);
    $screening = Screening::factory()->draft()->for(linkedVenue())->onEventbrite()->create(['eventbrite_published_at' => now()]);

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/unpublish/'))->toHaveCount(1)
        ->and(sentToEventbrite('POST', 'events/1001/ticket_classes/2001/')->sole()['ticket_class']['hidden'])->toBeTrue()
        ->and($screening->fresh()->eventbrite_published_at)->toBeNull();
});

it('stops sales instead of unpublishing an event that has sold tickets', function () {
    fakeEventbrite(existingEventResponses(ticketClasses: [
        ['id' => '2001', 'name' => 'Adult', 'quantity_sold' => 3],
        ['id' => '2002', 'name' => 'Child', 'quantity_sold' => 0],
    ]));
    $screening = Screening::factory()->draft()->for(linkedVenue())->onEventbrite()->create();

    app(SyncScreeningToEventbrite::class)($screening);

    expect(sentToEventbrite('POST', 'events/1001/ticket_classes/2001/')->sole()['ticket_class']['hidden'])->toBeTrue()
        ->and(sentToEventbrite('POST', 'events/1001/ticket_classes/2002/')->sole()['ticket_class']['hidden'])->toBeTrue()
        ->and(sentToEventbrite('POST', 'events/1001/unpublish/'))->toBeEmpty()
        ->and($screening->fresh()->eventbrite_tickets_sold)->toBe(3);
});
