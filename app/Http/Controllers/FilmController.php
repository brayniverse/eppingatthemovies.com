<?php

namespace App\Http\Controllers;

use App\Enums\PublishingStatus;
use App\Enums\TicketAvailability;
use App\Models\Screening;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class FilmController extends Controller
{
    /**
     * List every announced screening still to come.
     */
    public function upcoming(): Response
    {
        return Inertia::render('whats-on', [
            'films' => Screening::with('venue')->visible()->upcoming()->get()->map(fn (Screening $screening) => self::summary($screening)),
        ]);
    }

    /**
     * List the films we have shown, most recent first.
     */
    public function index(): Response
    {
        $films = Screening::with('venue')
            ->visible()
            ->where('status', PublishingStatus::Approved)
            ->where('starts_at', '<', now())
            ->orderByDesc('starts_at')
            ->paginate(24)
            ->through(fn (Screening $screening) => self::summary($screening));

        return Inertia::render('films/index', [
            'films' => $films,
        ]);
    }

    /**
     * Show a published screening. Past and cancelled screenings keep their page so it can go on
     * being found in search.
     */
    public function show(string $slug): Response
    {
        $screening = Screening::with('venue')->visible()->where('slug', $slug)->firstOrFail();
        $isPast = $screening->starts_at->isPast();

        return Inertia::render('films/show', [
            'film' => [
                ...self::summary($screening),
                'isPast' => $isPast,
            ],
            'seo' => [
                'title' => $this->pageTitle($screening, $isPast),
                'description' => $this->pageDescription($screening, $isPast),
                'image' => $screening->backdrop_url ?? $screening->poster_url,
                'jsonLd' => $this->structuredData($screening),
            ],
            'upcomingFilms' => $isPast || $screening->status === PublishingStatus::Cancelled
                ? Screening::with('venue')->visible()->upcoming()->where('status', PublishingStatus::Approved)->take(3)->get()->map(fn (Screening $upcoming) => self::summary($upcoming))
                : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function summary(Screening $screening): array
    {
        $startsAt = $screening->starts_at->setTimezone(config('app.display_timezone'));

        return [
            'id' => $screening->id,
            'slug' => $screening->slug,
            'title' => $screening->title,
            'director' => $screening->director,
            'year' => $screening->year,
            'runtime' => $screening->runtime,
            'certificate' => $screening->certificate,
            'synopsis' => $screening->synopsis,
            'cast' => $screening->cast ?? [],
            'accompaniment' => $screening->accompaniment,
            'posterUrl' => $screening->poster_url,
            'backdropUrl' => $screening->backdrop_url,
            'date' => $startsAt->format('l j F'),
            'dateWithYear' => $startsAt->format('l j F Y'),
            'month' => $startsAt->format('F Y'),
            'dateShort' => [
                'day' => $startsAt->format('D'),
                'num' => $startsAt->format('j'),
                'mon' => $startsAt->format('M'),
            ],
            'time' => $startsAt->format('H:i'),
            'doorsTime' => $screening->doors_open_at->setTimezone(config('app.display_timezone'))->format('H:i'),
            'adultPrice' => self::formatPrice($screening->adult_price),
            'childPrice' => $screening->child_price === null ? null : self::formatPrice($screening->child_price),
            'priceNote' => $screening->display_price_note,
            'location' => $screening->venue?->name,
            'address' => $screening->venue?->address,
            'eventbriteUrl' => $screening->eventbrite_url,
            'eventbriteEventId' => $screening->eventbrite_event_id,
            'availability' => $screening->ticketAvailability()?->value,
            'cancelled' => $screening->status === PublishingStatus::Cancelled,
        ];
    }

    /**
     * Format a price in pence, showing pence only when there are some: £7, £7.50.
     */
    public static function formatPrice(int $pence): string
    {
        return '£'.($pence % 100 === 0 ? number_format($pence / 100) : number_format($pence / 100, 2));
    }

    /**
     * Name the film, the venue and, while tickets are on sale, the date, which are what people search for.
     */
    private function pageTitle(Screening $screening, bool $isPast): string
    {
        $film = $screening->year ? "{$screening->title} ({$screening->year})" : $screening->title;
        $venue = $screening->venue?->name;

        if ($isPast) {
            return $venue ? "{$film} at {$venue}" : $film;
        }

        $date = $screening->starts_at->setTimezone(config('app.display_timezone'))->format('D j M');

        return $venue ? "{$film} — {$date} at {$venue}" : "{$film} — {$date}";
    }

    private function pageDescription(Screening $screening, bool $isPast): string
    {
        $venue = $screening->venue?->name ?? 'Epping at the Movies';
        $date = $screening->starts_at->setTimezone(config('app.display_timezone'))->format('l j F Y');

        if ($isPast) {
            return Str::limit("{$screening->title} was shown at {$venue} on {$date}. ".($screening->synopsis ?? ''), 160);
        }

        $prices = 'Tickets '.self::formatPrice($screening->adult_price).' adults'
            .($screening->child_price === null ? '' : ', '.self::formatPrice($screening->child_price).' children')
            .'.';

        $intro = $screening->synopsis ?? "{$screening->title} at {$venue} on {$date}.";

        return Str::limit($intro, 155 - strlen($prices) - 1).' '.$prices;
    }

    /**
     * Describe the screening as a schema.org ScreeningEvent so search engines can list it as an event.
     *
     * @return array<string, mixed>
     */
    private function structuredData(Screening $screening): array
    {
        $isCancelled = $screening->status === PublishingStatus::Cancelled;

        $offers = collect([
            'Adult' => $screening->adult_price,
            'Child' => $screening->child_price,
        ])->filter(fn (?int $price) => $price !== null)->map(fn (int $price, string $name) => [
            '@type' => 'Offer',
            'name' => $name,
            'price' => number_format($price / 100, 2, '.', ''),
            'priceCurrency' => 'GBP',
            'url' => $screening->eventbrite_url ?? route('films.show', $screening->slug),
            'availability' => $screening->ticketAvailability() === TicketAvailability::SoldOut
                ? 'https://schema.org/SoldOut'
                : 'https://schema.org/InStock',
        ])->values()->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ScreeningEvent',
            'name' => $screening->title,
            'url' => route('films.show', $screening->slug),
            'description' => $screening->synopsis,
            'startDate' => $screening->starts_at->setTimezone(config('app.display_timezone'))->toIso8601String(),
            'eventStatus' => $isCancelled ? 'https://schema.org/EventCancelled' : 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'image' => array_values(array_filter([$screening->backdrop_url, $screening->poster_url])) ?: null,
            'location' => $screening->venue ? array_filter([
                '@type' => 'Place',
                'name' => $screening->venue->name,
                'address' => $screening->venue->address,
            ]) : null,
            'organizer' => [
                '@type' => 'Organization',
                'name' => 'Epping at the Movies',
                'url' => route('home'),
            ],
            'offers' => $isCancelled ? null : $offers,
            'workPresented' => array_filter([
                '@type' => 'Movie',
                'name' => $screening->title,
                'dateCreated' => $screening->year ? (string) $screening->year : null,
                'image' => $screening->poster_url,
                'director' => $screening->director ? ['@type' => 'Person', 'name' => $screening->director] : null,
                'actor' => collect($screening->cast ?? [])->map(fn (string $name) => ['@type' => 'Person', 'name' => $name])->all() ?: null,
            ]),
        ], fn (mixed $value) => $value !== null);
    }
}
