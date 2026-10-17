<?php

use App\Enums\Permission;
use App\Enums\PublishingTransition;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;

test('posts use the posts permissions, not the programme ones', function () {
    $post = Post::factory()->draft()->create();

    expect(userWithPermissions(Permission::PostsEdit)->can('update', $post))->toBeTrue()
        ->and(Gate::forUser(userWithPermissions(Permission::ProgrammeEdit))->inspect('update', $post)->status())->toBe(404);
});

test('posts can be unpublished but not cancelled', function (PublishingTransition $transition, bool $allowed) {
    expect(userWithPermissions(Permission::PostsPublish)->can('transition', [Post::factory()->create(), $transition]))->toBe($allowed);
})->with([
    'unpublish' => [PublishingTransition::Unpublish, true],
    'cancel' => [PublishingTransition::Cancel, false],
]);

test('posts.edit can preview Markdown, posts.view cannot', function () {
    expect(userWithPermissions(Permission::PostsEdit)->can('preview', Post::class))->toBeTrue()
        ->and(userWithPermissions(Permission::PostsView)->can('preview', Post::class))->toBeFalse();
});
