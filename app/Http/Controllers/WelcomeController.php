<?php

namespace App\Http\Controllers;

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
            'nextFilm' => $nextFilm ? FilmController::summary($nextFilm) : null,
            'upcomingFilms' => $upcomingFilms->map(fn (Screening $screening) => FilmController::summary($screening))->values(),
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
}
