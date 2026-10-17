<?php

use App\Models\NewsletterEdition;
use App\Models\Post;
use App\Models\Screening;

it('lists the public pages and published posts', function () {
    Post::factory()->create(['slug' => 'summer-season', 'updated_at' => '2026-06-01 12:00:00']);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee('<loc>'.route('home').'</loc>', false)
        ->assertSee('<loc>'.route('whats-on').'</loc>', false)
        ->assertSee('<loc>'.route('films.index').'</loc>', false)
        ->assertSee('<loc>'.route('news.index').'</loc>', false)
        ->assertSee('<loc>'.route('volunteer.create').'</loc>', false)
        ->assertSee('<loc>'.route('sponsor.create').'</loc>', false)
        ->assertSee('<loc>'.route('visit').'</loc>', false)
        ->assertSee('<loc>'.route('faq').'</loc>', false)
        ->assertSee('<loc>'.route('about').'</loc>', false)
        ->assertSee('<loc>'.route('news.show', 'summer-season').'</loc>', false)
        ->assertSee('<lastmod>2026-06-01T12:00:00+00:00</lastmod>', false);
});

it('leaves out posts that are not published yet', function (string $state) {
    Post::factory()->{$state}()->create(['slug' => 'secret']);

    $this->get(route('sitemap'))->assertDontSee(route('news.show', 'secret'));
})->with(['draft', 'inReview', 'scheduled']);

it('lists published screenings, including past and cancelled ones', function () {
    Screening::factory()->withTitle('Jaws')->past()->create();
    Screening::factory()->withTitle('Alien')->cancelled()->create();

    $this->get(route('sitemap'))
        ->assertSee('<loc>'.route('films.show', 'jaws').'</loc>', false)
        ->assertSee('<loc>'.route('films.show', 'alien').'</loc>', false);
});

it('leaves out screenings that are not announced yet', function () {
    Screening::factory()->withTitle('Jaws')->hidden()->create();

    $this->get(route('sitemap'))->assertDontSee(route('films.show', 'jaws'));
});

it('lists the newsletter archive and its visible editions', function () {
    NewsletterEdition::factory()->create(['slug' => 'october']);
    NewsletterEdition::factory()->hidden()->create(['slug' => 'withdrawn']);

    $this->get(route('sitemap'))
        ->assertSee('<loc>'.route('newsletter.index').'</loc>', false)
        ->assertSee('<loc>'.route('newsletter.show', 'october').'</loc>', false)
        ->assertDontSee(route('newsletter.show', 'withdrawn'));
});
