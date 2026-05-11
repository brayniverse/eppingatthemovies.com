<?php

namespace App\Http\Controllers;

use App\Models\Screening;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function __invoke(): Response
    {
        $screenings = Screening::visible()->upcoming()->get();

        $nextFilm = $screenings->first();
        $upcomingFilms = $screenings->skip(1)->take(5)->values();

        return Inertia::render('welcome', [
            'nextFilm' => $nextFilm ? $this->formatScreening($nextFilm) : null,
            'upcomingFilms' => $upcomingFilms->map(fn ($screening) => $this->formatScreening($screening))->values(),
        ]);
    }

    private function formatScreening(Screening $screening): array
    {
        return [
            'id' => $screening->id,
            'title' => $screening->effective_title,
            'director' => $screening->effective_director,
            'year' => $screening->effective_year,
            'runtime' => $screening->effective_runtime,
            'certificate' => $screening->effective_certificate,
            'synopsis' => $screening->effective_synopsis,
            'cast' => $screening->effective_cast,
            'posterUrl' => $screening->effective_poster_url,
            'backdropUrl' => $screening->effective_backdrop_url,
            'date' => $screening->starts_at->format('l j F'),
            'dateShort' => [
                'day' => $screening->starts_at->format('D'),
                'num' => $screening->starts_at->format('j'),
                'mon' => $screening->starts_at->format('M'),
            ],
            'time' => $screening->starts_at->format('H:i'),
            'doorsTime' => $screening->starts_at->subMinutes(30)->format('H:i'),
            'adultPrice' => '£' . number_format($screening->adult_price / 100, 0),
            'childPrice' => '£' . number_format($screening->child_price / 100, 0),
            'location' => $screening->location,
            'eventbriteUrl' => $screening->eventbrite_url,
        ];
    }
}
