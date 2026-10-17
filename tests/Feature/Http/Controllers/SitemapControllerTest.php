<?php

use App\Models\Post;

it('lists the public pages and published posts', function () {
    Post::factory()->create(['slug' => 'summer-season', 'updated_at' => '2026-06-01 12:00:00']);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee('<loc>'.route('home').'</loc>', false)
        ->assertSee('<loc>'.route('news.index').'</loc>', false)
        ->assertSee('<loc>'.route('volunteer.create').'</loc>', false)
        ->assertSee('<loc>'.route('news.show', 'summer-season').'</loc>', false)
        ->assertSee('<lastmod>2026-06-01T12:00:00+00:00</lastmod>', false);
});

it('leaves out posts that are not published yet', function (string $state) {
    Post::factory()->{$state}()->create(['slug' => 'secret']);

    $this->get(route('sitemap'))->assertDontSee(route('news.show', 'secret'));
})->with(['draft', 'inReview', 'scheduled']);
