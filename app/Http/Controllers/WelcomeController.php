<?php

namespace App\Http\Controllers;

use App\Enums\PublishingStatus;
use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\VolunteerRole;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function __invoke(): Response
    {
        $screenings = Screening::with('venue')->visible()->upcoming()->get();

        $nextFilm = $screenings->first();
        $upcomingFilms = $screenings->skip(1)->take(5)->values();

        return Inertia::render('welcome', [
            'nextFilm' => $nextFilm ? $this->formatScreening($nextFilm) : null,
            'upcomingFilms' => $upcomingFilms->map(fn ($screening) => $this->formatScreening($screening))->values(),
            'volunteerRoles' => VolunteerRole::where('is_visible', true)->ordered()->get()->map(fn (VolunteerRole $role) => [
                'id' => $role->id,
                'title' => $role->title,
                'icon' => $role->icon->value,
                'need' => $role->need,
                'urgent' => $role->is_urgent,
                'skills' => $role->skills ?? [],
                'commit' => $role->commitment,
                'blurb' => $role->blurb,
                'acceptingApplications' => $role->is_accepting_applications,
            ]),
            'sponsors' => Sponsor::where('is_visible', true)->ordered()->get()->map(fn (Sponsor $sponsor) => [
                'name' => $sponsor->name,
                'role' => $sponsor->category,
                'logoUrl' => $sponsor->logoUrl(),
                'websiteUrl' => $sponsor->website_url,
            ]),
            'latestPosts' => Post::visible()->orderByDesc('visible_after')->latest()->take(3)->get()->map(fn (Post $post) => NewsController::summary($post)),
        ]);
    }

    private function formatScreening(Screening $screening): array
    {
        $startsAt = $screening->starts_at->setTimezone(config('app.display_timezone'));

        return [
            'id' => $screening->id,
            'title' => $screening->title,
            'director' => $screening->director,
            'year' => $screening->year,
            'runtime' => $screening->runtime,
            'certificate' => $screening->certificate,
            'synopsis' => $screening->synopsis,
            'cast' => $screening->cast ?? [],
            'posterUrl' => $screening->poster_url,
            'backdropUrl' => $screening->backdrop_url,
            'date' => $startsAt->format('l j F'),
            'dateShort' => [
                'day' => $startsAt->format('D'),
                'num' => $startsAt->format('j'),
                'mon' => $startsAt->format('M'),
            ],
            'time' => $startsAt->format('H:i'),
            'doorsTime' => $startsAt->subMinutes(30)->format('H:i'),
            'adultPrice' => '£'.number_format($screening->adult_price / 100, 0),
            'childPrice' => '£'.number_format($screening->child_price / 100, 0),
            'location' => $screening->venue?->name,
            'address' => $screening->venue?->address,
            'eventbriteUrl' => $screening->eventbrite_url,
            'eventbriteEventId' => $screening->eventbrite_event_id,
            'availability' => $screening->ticketAvailability()?->value,
            'cancelled' => $screening->status === PublishingStatus::Cancelled,
        ];
    }
}
