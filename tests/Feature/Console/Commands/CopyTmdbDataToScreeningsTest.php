<?php

use App\Models\Screening;
use Illuminate\Support\Facades\Http;

it('fills blank details from TMDB without overwriting edited ones', function () {
    Http::fake(['api.themoviedb.org/3/movie/123*' => Http::response([
        'id' => 123,
        'imdb_id' => 'tt0000123',
        'title' => 'TMDB Title',
        'release_date' => '2020-06-15',
        'runtime' => 112,
        'overview' => 'A synopsis.',
        'poster_path' => null,
        'backdrop_path' => null,
        'credits' => ['crew' => [['job' => 'Director', 'name' => 'A Director']], 'cast' => []],
        'release_dates' => ['results' => []],
    ])]);
    $screening = Screening::factory()->create(['tmdb_id' => 123, 'title' => 'Our Title', 'director' => null, 'runtime' => null]);

    $this->artisan('screenings:copy-tmdb-data')->assertSuccessful();

    expect($screening->fresh())
        ->title->toBe('Our Title')
        ->director->toBe('A Director')
        ->runtime->toBe(112);
});
