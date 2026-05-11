<?php

use App\Models\Screening;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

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

test('effective_title returns the override title when set', function () {
    $screening = Screening::factory()->create(['title' => 'My Override Title']);

    expect($screening->effective_title)->toBe('My Override Title');
});

test('effective_title falls back to tmdb cache data', function () {
    $screening = Screening::factory()->create(['title' => null, 'tmdb_id' => 99]);
    Cache::put('tmdb.99', ['title' => 'Cached TMDb Title'], 60);

    expect($screening->effective_title)->toBe('Cached TMDb Title');
});

test('effective_title returns null when no override and no tmdb cache', function () {
    $screening = Screening::factory()->create(['title' => null, 'tmdb_id' => null]);

    expect($screening->effective_title)->toBeNull();
});

test('effective_cast returns empty array when no cast and no tmdb cache', function () {
    $screening = Screening::factory()->create(['cast' => null, 'tmdb_id' => null]);

    expect($screening->effective_cast)->toBe([]);
});

test('effective_cast prefers override over tmdb', function () {
    $screening = Screening::factory()->create(['cast' => ['Actor A', 'Actor B'], 'tmdb_id' => 99]);
    Cache::put('tmdb.99', ['cast' => ['TMDb Actor']], 60);

    expect($screening->effective_cast)->toBe(['Actor A', 'Actor B']);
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
