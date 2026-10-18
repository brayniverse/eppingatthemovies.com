<?php

use App\Models\NewsletterEdition;
use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\User;
use App\Models\VolunteerRole;

beforeEach(function () {
    $this->bookable = Screening::factory()->create([
        'title' => 'The General',
        'starts_at' => now()->addDays(7)->setTime(19, 30),
        'synopsis' => 'A train driver chases the locomotive he loves across enemy lines.',
        'eventbrite_url' => 'https://www.eventbrite.co.uk/e/the-general-123',
    ]);
    $this->soldOut = Screening::factory()->create([
        'title' => 'Safety Last!',
        'starts_at' => now()->addDays(14)->setTime(19, 30),
        'eventbrite_url' => 'https://www.eventbrite.co.uk/e/safety-last-456',
        'capacity' => 100,
        'eventbrite_tickets_sold' => 100,
    ]);
    VolunteerRole::factory()->create();
    Sponsor::factory()->create();
    Post::factory()->create();
    NewsletterEdition::factory()->create();
});

it('has no accessibility issues on public pages', function (string $path) {
    visit($path)
        ->assertNoJavaScriptErrors()
        ->assertNoAccessibilityIssues(3);
})->with([
    'home' => '/',
    "what's on" => '/whats-on',
    'films we have shown' => '/films',
    'about' => '/about',
    'faq' => '/faq',
    'visit' => '/visit',
    'news' => '/news',
    'newsletter' => '/newsletter',
    'volunteer' => '/volunteer',
    'sponsor' => '/sponsor',
    'sign in' => '/login',
    'register' => '/register',
    'forgot password' => '/forgot-password',
]);

it('has no accessibility issues on film pages', function () {
    visit([
        route('films.show', $this->bookable->slug, false),
        route('films.show', $this->soldOut->slug, false),
    ])
        ->assertNoJavaScriptErrors()
        ->assertNoAccessibilityIssues(3);
});

it('has no accessibility issues on my bookings', function () {
    $this->actingAs(User::factory()->create());

    visit('/dashboard')
        ->assertSee('My bookings')
        ->assertNoJavaScriptErrors()
        ->assertNoAccessibilityIssues(3);
});

it('does not overflow sideways on a phone', function (string $path) {
    visit($path)
        ->on()->mobile()
        ->assertScript('document.documentElement.scrollWidth <= window.innerWidth', true);
})->with(['/', '/whats-on', '/volunteer', '/login']);

it('renders the sponsor and newsletter pages without the admin chrome', function (string $path) {
    visit($path)
        ->assertPresent('.eatm-page')
        ->assertNotPresent('[data-slot="sidebar"]')
        ->assertNoJavaScriptErrors();
})->with(['/sponsor', '/newsletter']);

it('links to Eventbrite in the same tab and offers paying on the door', function () {
    visit(route('films.show', $this->bookable->slug, false))
        ->assertAttribute('a[href="https://www.eventbrite.co.uk/e/the-general-123"]', 'href', 'https://www.eventbrite.co.uk/e/the-general-123')
        ->assertAttributeMissing('a[href="https://www.eventbrite.co.uk/e/the-general-123"]', 'target')
        ->assertSee('Book tickets on Eventbrite')
        ->assertSee('Prefer not to book online? Pay on the door (card only), subject to availability.');
});

it('says a sold-out screening is sold out without a booking button', function () {
    visit(route('films.show', $this->soldOut->slug, false))
        ->assertSee('Sold out — we sometimes have returns on the door.')
        ->assertDontSee('Book tickets on Eventbrite');
});

it('summarises form errors and moves focus to the summary', function () {
    visit('/volunteer')
        ->press('Send my application')
        ->assertSee('There is a problem')
        ->assertScript('document.activeElement.getAttribute("aria-labelledby")', 'error-summary-title')
        ->assertAttribute('#name', 'aria-invalid', 'true')
        ->assertNoAccessibilityIssues(3);
});
