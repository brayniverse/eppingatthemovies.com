<?php

use App\Models\Post;
use Inertia\Testing\AssertableInertia as Assert;

it('lists only approved posts that have been announced', function () {
    Post::factory()->create(['title' => 'Live']);
    Post::factory()->draft()->create();
    Post::factory()->inReview()->create();
    Post::factory()->scheduled()->create();

    $this->get(route('news.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('news/index')
            ->has('posts.data', 1)
            ->where('posts.data.0.title', 'Live'));
});

it('shows a published post by its slug', function () {
    Post::factory()->create(['slug' => 'summer-season', 'content' => '## Hello']);

    $this->get(route('news.show', 'summer-season'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('news/show')
            ->where('post.content_html', "<h2>Hello</h2>\n"));
});

it('returns 404 for posts that are not published yet', function (string $state) {
    Post::factory()->{$state}()->create(['slug' => 'secret']);

    $this->get(route('news.show', 'secret'))->assertNotFound();
})->with(['draft', 'inReview', 'scheduled']);

it('keeps posts when their author is deleted', function () {
    $post = Post::factory()->create();

    $post->author->delete();

    expect($post->fresh())->not->toBeNull()
        ->and($post->fresh()->user_id)->toBeNull();
});
