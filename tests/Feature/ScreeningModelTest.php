<?php

use App\Enums\EventbriteSyncStatus;
use App\Enums\PublishingStatus;
use App\Enums\TicketAvailability;
use App\Jobs\SyncEventbriteEvent;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

test('visible scope excludes screenings with a future visible_after', function () {
    Screening::factory()->create(['visible_after' => now()->addDay()]);
    Screening::factory()->create(['visible_after' => null]);

    expect(Screening::visible()->count())->toBe(1);
});

test('visible scope includes screenings with a past visible_after', function () {
    Screening::factory()->create(['visible_after' => now()->subMinute()]);

    expect(Screening::visible()->count())->toBe(1);
});

test('visible scope only includes approved and cancelled screenings', function (PublishingStatus $status, bool $visible) {
    Screening::factory()->create(['status' => $status, 'visible_after' => null]);

    expect(Screening::visible()->exists())->toBe($visible);
})->with([
    'draft' => [PublishingStatus::Draft, false],
    'in review' => [PublishingStatus::InReview, false],
    'approved' => [PublishingStatus::Approved, true],
    'cancelled' => [PublishingStatus::Cancelled, true],
]);

test('visible scope includes screenings with no visible_after', function () {
    Screening::factory()->count(3)->create(['visible_after' => null]);

    expect(Screening::visible()->count())->toBe(3);
});

test('upcoming scope excludes past screenings', function () {
    Screening::factory()->past()->create();
    Screening::factory()->create(['starts_at' => now()->addDays(2)]);

    expect(Screening::upcoming()->count())->toBe(1);
});

test('upcoming scope returns screenings ordered by date ascending', function () {
    Screening::factory()->create(['starts_at' => now()->addDays(10)]);
    Screening::factory()->create(['starts_at' => now()->addDays(2)]);
    Screening::factory()->create(['starts_at' => now()->addDays(5)]);

    $dates = Screening::upcoming()->pluck('starts_at')->toArray();

    expect($dates[0])->toBeLessThan($dates[1])
        ->and($dates[1])->toBeLessThan($dates[2]);
});

test('child_price can be null for non-child-friendly screenings', function () {
    $screening = Screening::factory()->withoutChildPrice()->create();

    expect($screening->child_price)->toBeNull();
});

test('factory defaults adult price to 700 pence and child price to 250 pence', function () {
    $screening = Screening::factory()->make();

    expect($screening->adult_price)->toBe(700)
        ->and($screening->child_price)->toBe(250);
});

test('missing publishing details lists what a bare draft still needs', function () {
    $screening = Screening::factory()->bareDraft()->create();

    expect($screening->missingPublishingDetails())->toBe(['a date and time', 'a venue', 'an adult price', 'a capacity']);
});

test('changing a synced detail queues an Eventbrite sync', function () {
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $screening = Screening::factory()->create();

    $screening->update(['title' => 'Renamed']);

    Queue::assertPushed(SyncEventbriteEvent::class, fn (SyncEventbriteEvent $job) => $job->screening->is($screening));
    expect($screening->fresh()->eventbrite_sync_status)->toBe(EventbriteSyncStatus::Pending);
});

test('changes that need no Eventbrite sync queue nothing', function (string $factoryState, array $changes) {
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $screening = Screening::factory()->{$factoryState}()->create();

    $screening->update($changes);

    Queue::assertNotPushed(SyncEventbriteEvent::class);
})->with([
    'an approved screening\'s poster' => ['visible', ['poster_url' => 'https://example.com/poster.jpg']],
    'a draft never approved' => ['draft', ['title' => 'Renamed']],
    'a screening that is over' => ['past', ['title' => 'Renamed']],
]);

test('no Eventbrite sync is queued without Eventbrite credentials', function () {
    Queue::fake([SyncEventbriteEvent::class]);
    $screening = Screening::factory()->create();

    $screening->update(['title' => 'Renamed']);

    Queue::assertNotPushed(SyncEventbriteEvent::class);
});

test('changing a venue queues syncs for its upcoming linked screenings', function () {
    Queue::fake([SyncEventbriteEvent::class]);
    fakeEventbrite();
    $venue = Venue::factory()->create();
    $linked = Screening::factory()->for($venue)->onEventbrite()->create();
    Screening::factory()->for($venue)->onEventbrite('1002')->past()->create();
    Screening::factory()->for($venue)->create();

    $venue->update(['capacity' => 90]);

    Queue::assertPushedTimes(SyncEventbriteEvent::class, 1);
    Queue::assertPushed(SyncEventbriteEvent::class, fn (SyncEventbriteEvent $job) => $job->screening->is($linked));
});

test('ticket capacity is the screening\'s own, or else its venue\'s', function () {
    $venue = Venue::factory()->create(['capacity' => 70]);

    expect(Screening::factory()->for($venue)->create(['capacity' => null])->ticket_capacity)->toBe(70)
        ->and(Screening::factory()->for($venue)->create(['capacity' => 50])->ticket_capacity)->toBe(50);
});

test('ticket availability compares tickets sold with the capacity', function (?int $sold, ?TicketAvailability $availability) {
    $screening = Screening::factory()->make(['capacity' => 100, 'eventbrite_tickets_sold' => $sold]);

    expect($screening->ticketAvailability())->toBe($availability);
})->with([
    'sales unknown' => [null, null],
    'plenty left' => [84, null],
    'at 15% left' => [85, TicketAvailability::FewLeft],
    'none left' => [100, TicketAvailability::SoldOut],
    'oversold' => [103, TicketAvailability::SoldOut],
]);

test('a screening gets a slug from its title once it is approved', function () {
    $screening = Screening::factory()->draft()->withTitle('The Grand Budapest Hotel')->create();

    expect($screening->slug)->toBeNull();

    $screening->forceFill(['status' => PublishingStatus::Approved])->save();

    expect($screening->fresh()->slug)->toBe('the-grand-budapest-hotel');
});

test('a screening keeps its slug when its title changes', function () {
    $screening = Screening::factory()->withTitle('Jaws')->create();

    $screening->update(['title' => 'Jaws 2']);

    expect($screening->fresh()->slug)->toBe('jaws');
});

test('a repeat showing of a film gets the month and year in its slug, then a number', function () {
    Screening::factory()->withTitle('Jaws')->create(['starts_at' => '2027-07-02 19:30:00']);
    $repeat = Screening::factory()->withTitle('Jaws')->create(['starts_at' => '2029-08-03 19:30:00']);
    $sameMonth = Screening::factory()->withTitle('Jaws')->create(['starts_at' => '2029-08-17 19:30:00']);

    expect($repeat->slug)->toBe('jaws-aug-2029')
        ->and($sameMonth->slug)->toBe('jaws-aug-2029-2');
});

test('a deleted screening keeps its slug from being reused', function () {
    Screening::factory()->withTitle('Jaws')->create()->delete();

    expect(Screening::factory()->withTitle('Jaws')->create(['starts_at' => '2029-08-03 19:30:00'])->slug)->toBe('jaws-aug-2029');
});
