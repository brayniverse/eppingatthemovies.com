<?php

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Models\Post;
use App\Notifications\PublishableSubmitted;
use Illuminate\Support\Facades\Notification;

it('submits a post and emails post publishers, not screening publishers', function () {
    Notification::fake();
    $postPublisher = userWithPermissions(Permission::PostsPublish);
    $screeningPublisher = userWithPermissions(Permission::ProgrammePublish);
    $post = Post::factory()->draft()->create();

    $this->actingAs(userWithPermissions(Permission::PostsEdit))
        ->post(route('admin.news.transitions.store', [$post, 'submit']))
        ->assertRedirect(route('admin.news.show', $post));

    expect($post->fresh()->status)->toBe(PublishingStatus::InReview);
    Notification::assertSentTo($postPublisher, PublishableSubmitted::class);
    Notification::assertNotSentTo($screeningPublisher, PublishableSubmitted::class);
});

it('returns 403 for cancelling a post', function () {
    $this->actingAs(userWithPermissions(Permission::PostsPublish))
        ->post(route('admin.news.transitions.store', [Post::factory()->create(), 'cancel']))
        ->assertForbidden();
});
