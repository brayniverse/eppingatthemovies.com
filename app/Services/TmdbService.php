<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Cache;

class TmdbService
{
    private string $baseUrl;

    private string $imageBaseUrl;

    public function __construct(private readonly HttpFactory $http)
    {
        $this->baseUrl = config('services.tmdb.base_url');
        $this->imageBaseUrl = config('services.tmdb.image_base_url');
    }

    public function search(string $query): array
    {
        $response = $this->client()
            ->get("{$this->baseUrl}/search/movie", ['query' => $query]);

        if (! $response->successful()) {
            return [];
        }

        return collect($response->json('results', []))
            ->map(fn (array $movie) => [
                'id' => $movie['id'],
                'title' => $movie['title'],
                'year' => $movie['release_date'] ? (int) substr($movie['release_date'], 0, 4) : null,
                'poster_url' => $movie['poster_path']
                    ? "{$this->imageBaseUrl}/w92{$movie['poster_path']}"
                    : null,
            ])
            ->values()
            ->all();
    }

    public function getMovie(int $tmdbId): ?array
    {
        return Cache::remember("tmdb.{$tmdbId}", now()->addHours(24), function () use ($tmdbId) {
            $response = $this->client()
                ->get("{$this->baseUrl}/movie/{$tmdbId}", [
                    'append_to_response' => 'credits,release_dates',
                ]);

            if (! $response->successful()) {
                return null;
            }

            return $this->normalise($response->json());
        });
    }

    /**
     * @return array{tmdb_id: int, imdb_id: string|null, title: string, year: int|null, runtime: int|null, synopsis: string|null, certificate: string|null, director: string|null, cast: string[], poster_url: string|null, backdrop_url: string|null}
     */
    private function normalise(array $data): array
    {
        $credits = $data['credits'] ?? [];
        $releaseDates = $data['release_dates']['results'] ?? [];

        $director = collect($credits['crew'] ?? [])
            ->firstWhere('job', 'Director');

        $certificate = $this->extractCertificate($releaseDates, 'GB')
            ?? $this->extractCertificate($releaseDates, 'US');

        $cast = collect($credits['cast'] ?? [])
            ->take(5)
            ->pluck('name')
            ->values()
            ->all();

        return [
            'tmdb_id' => $data['id'],
            'imdb_id' => $data['imdb_id'] ?? null,
            'title' => $data['title'],
            'year' => $data['release_date'] ? (int) substr($data['release_date'], 0, 4) : null,
            'runtime' => $data['runtime'] ?: null,
            'synopsis' => $data['overview'] ?: null,
            'certificate' => $certificate,
            'director' => $director ? $director['name'] : null,
            'cast' => $cast,
            'poster_url' => $data['poster_path']
                ? "{$this->imageBaseUrl}/w500{$data['poster_path']}"
                : null,
            'backdrop_url' => $data['backdrop_path']
                ? "{$this->imageBaseUrl}/w1280{$data['backdrop_path']}"
                : null,
        ];
    }

    private function extractCertificate(array $releaseDates, string $countryCode): ?string
    {
        $country = collect($releaseDates)->firstWhere('iso_3166_1', $countryCode);

        if (! $country) {
            return null;
        }

        $certification = collect($country['release_dates'] ?? [])
            ->filter(fn ($r) => ! empty($r['certification']))
            ->first();

        return $certification['certification'] ?? null;
    }

    private function client(): \Illuminate\Http\Client\PendingRequest
    {
        return $this->http->withToken(config('services.tmdb.token'));
    }
}
