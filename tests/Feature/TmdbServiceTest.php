<?php

use App\Services\TmdbService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

test('search returns formatted movie results', function () {
    Http::fake([
        'api.themoviedb.org/3/search/movie*' => Http::response([
            'results' => [
                ['id' => 1, 'title' => 'Blue Moon', 'release_date' => '2025-01-15', 'poster_path' => '/abc.jpg'],
                ['id' => 2, 'title' => 'Blue Planet', 'release_date' => '', 'poster_path' => null],
            ],
        ]),
    ]);

    $results = app(TmdbService::class)->search('blue');

    expect($results)->toHaveCount(2)
        ->and($results[0]['id'])->toBe(1)
        ->and($results[0]['title'])->toBe('Blue Moon')
        ->and($results[0]['year'])->toBe(2025)
        ->and($results[1]['year'])->toBeNull()
        ->and($results[1]['poster_url'])->toBeNull();
});

test('search returns empty array on API failure', function () {
    Http::fake(['api.themoviedb.org/3/search/movie*' => Http::response([], 500)]);

    expect(app(TmdbService::class)->search('anything'))->toBe([]);
});

test('getMovie returns normalised data', function () {
    Http::fake([
        'api.themoviedb.org/3/movie/123*' => Http::response([
            'id' => 123,
            'imdb_id' => 'tt0000123',
            'title' => 'Test Film',
            'release_date' => '2020-06-15',
            'runtime' => 112,
            'overview' => 'A great film.',
            'poster_path' => '/poster.jpg',
            'backdrop_path' => '/backdrop.jpg',
            'credits' => [
                'crew' => [
                    ['job' => 'Director', 'name' => 'Jane Director'],
                    ['job' => 'Producer', 'name' => 'Bob Producer'],
                ],
                'cast' => [
                    ['name' => 'Actor One'],
                    ['name' => 'Actor Two'],
                    ['name' => 'Actor Three'],
                    ['name' => 'Actor Four'],
                    ['name' => 'Actor Five'],
                    ['name' => 'Actor Six'],
                ],
            ],
            'release_dates' => [
                'results' => [
                    [
                        'iso_3166_1' => 'GB',
                        'release_dates' => [
                            ['certification' => '15'],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $movie = app(TmdbService::class)->getMovie(123);

    expect($movie)->not->toBeNull()
        ->and($movie['title'])->toBe('Test Film')
        ->and($movie['year'])->toBe(2020)
        ->and($movie['runtime'])->toBe(112)
        ->and($movie['synopsis'])->toBe('A great film.')
        ->and($movie['director'])->toBe('Jane Director')
        ->and($movie['certificate'])->toBe('15')
        ->and($movie['cast'])->toHaveCount(5)
        ->and($movie['cast'][0])->toBe('Actor One')
        ->and($movie['imdb_id'])->toBe('tt0000123')
        ->and($movie['poster_url'])->toContain('/poster.jpg')
        ->and($movie['backdrop_url'])->toContain('/backdrop.jpg');
});

test('getMovie returns null on API failure', function () {
    Http::fake(['api.themoviedb.org/3/movie/999*' => Http::response([], 404)]);

    expect(app(TmdbService::class)->getMovie(999))->toBeNull();
});

test('getMovie caches the result and only calls the API once', function () {
    Http::fake([
        'api.themoviedb.org/3/movie/42*' => Http::response([
            'id' => 42,
            'imdb_id' => null,
            'title' => 'Cached Film',
            'release_date' => '2020-01-01',
            'runtime' => 90,
            'overview' => 'Synopsis.',
            'poster_path' => null,
            'backdrop_path' => null,
            'credits' => ['crew' => [], 'cast' => []],
            'release_dates' => ['results' => []],
        ]),
    ]);

    $service = app(TmdbService::class);
    $service->getMovie(42);
    $service->getMovie(42);

    Http::assertSentCount(1);
    expect(Cache::has('tmdb.42'))->toBeTrue();
});
