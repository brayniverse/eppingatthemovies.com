<?php

use App\Enums\PublishingStatus;
use App\Models\Screening;
use Illuminate\Foundation\Testing\RefreshDatabase;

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

    expect($screening->missingPublishingDetails())->toBe(['a date and time', 'a venue', 'an adult price']);
});
