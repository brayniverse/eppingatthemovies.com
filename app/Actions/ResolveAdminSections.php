<?php

namespace App\Actions;

use App\Models\NewsletterEdition;
use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\SponsorEnquiry;
use App\Models\User;
use App\Models\Venue;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use Spatie\Permission\Models\Role;

class ResolveAdminSections
{
    /**
     * Get the admin sections the user is allowed to see.
     *
     * @return list<array{key: string, title: string, href: string}>
     */
    public function __invoke(User $user): array
    {
        $sections = [
            ['key' => 'programme', 'title' => 'Programme', 'href' => route('admin.programme.index', absolute: false), 'visible' => $user->can('viewAny', Screening::class)],
            ['key' => 'news', 'title' => 'News', 'href' => route('admin.news.index', absolute: false), 'visible' => $user->can('viewAny', Post::class)],
            ['key' => 'newsletter', 'title' => 'Newsletter', 'href' => route('admin.newsletter.index', absolute: false), 'visible' => $user->can('viewAny', NewsletterEdition::class)],
            ['key' => 'applications', 'title' => 'Applications', 'href' => route('admin.applications.index', absolute: false), 'visible' => $user->can('viewAny', VolunteerApplication::class)],
            ['key' => 'volunteers', 'title' => 'Volunteers', 'href' => route('admin.volunteers.index', absolute: false), 'visible' => $user->can('manageMembers', VolunteerRole::class)],
            ['key' => 'volunteer-roles', 'title' => 'Volunteer roles', 'href' => route('admin.volunteer-roles.index', absolute: false), 'visible' => $user->can('viewAny', VolunteerRole::class)],
            ['key' => 'sponsors', 'title' => 'Sponsors', 'href' => route('admin.sponsors.index', absolute: false), 'visible' => $user->can('viewAny', Sponsor::class)],
            ['key' => 'sponsor-enquiries', 'title' => 'Sponsor enquiries', 'href' => route('admin.sponsor-enquiries.index', absolute: false), 'visible' => $user->can('viewAny', SponsorEnquiry::class)],
            ['key' => 'users', 'title' => 'Users', 'href' => route('admin.users.index', absolute: false), 'visible' => $user->can('viewAny', User::class)],
            ['key' => 'venues', 'title' => 'Venues', 'href' => route('admin.venues.index', absolute: false), 'visible' => $user->can('viewAny', Venue::class)],
            ['key' => 'roles', 'title' => 'Roles', 'href' => route('admin.roles.index', absolute: false), 'visible' => $user->can('viewAny', Role::class)],
        ];

        return collect($sections)
            ->filter(fn (array $section) => $section['visible'])
            ->map(fn (array $section) => collect($section)->except('visible')->all())
            ->values()
            ->all();
    }
}
