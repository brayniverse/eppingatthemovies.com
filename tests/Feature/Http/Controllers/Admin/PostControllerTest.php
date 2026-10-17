<?php

use App\Actions\TransitionPublishable;
use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
});

describe('index', function () {
    it('lists posts filtered by status', function () {
        Post::factory()->draft()->create(['title' => 'Draft post']);
        Post::factory()->create();

        $this->actingAs(userWithPermissions(Permission::PostsView))
            ->get(route('admin.news.index', ['status' => 'draft']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/news/index')
                ->has('posts.data', 1)
                ->where('posts.data.0.title', 'Draft post'));
    });

    it('returns 404 to users without a posts permission', function () {
        $this->actingAs(userWithPermissions(Permission::ProgrammeEdit))
            ->get(route('admin.news.index'))
            ->assertNotFound();
    });
});

describe('store', function () {
    it('creates a draft by the current user with a slug from the title', function () {
        Post::factory()->create(['slug' => 'summer-season']);
        $author = userWithPermissions(Permission::PostsEdit);

        $this->actingAs($author)
            ->post(route('admin.news.store'), ['title' => 'Summer season'])
            ->assertRedirect();

        $post = Post::latest('id')->first();

        expect($post->slug)->toBe('summer-season-2')
            ->and($post->status)->toBe(PublishingStatus::Draft)
            ->and($post->author->is($author))->toBeTrue();
    });

    it('resizes the cover image and stores it as WebP', function () {
        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->post(route('admin.news.store'), [
                'title' => 'Summer season',
                'cover_image' => UploadedFile::fake()->image('cover.jpg', 3000, 2000),
            ])
            ->assertSessionHasNoErrors();

        $path = Post::sole()->cover_image_path;

        Storage::disk('public')->assertExists($path);
        expect($path)->toEndWith('.webp')
            ->and(getimagesizefromstring(Storage::disk('public')->get($path))[0])->toBe(1600);
    });

    it('rejects files that are not images', function () {
        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->post(route('admin.news.store'), [
                'title' => 'Summer season',
                'cover_image' => UploadedFile::fake()->create('cover.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['cover_image' => 'The cover image field must be an image.']);
    });

    it('rejects a slug that is already taken', function () {
        Post::factory()->create(['slug' => 'summer-season']);

        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->post(route('admin.news.store'), ['title' => 'Another', 'slug' => 'summer-season'])
            ->assertSessionHasErrors(['slug' => 'The slug has already been taken.']);
    });
});

describe('update', function () {
    it('changes the slug of a post that has never been approved', function () {
        $post = Post::factory()->draft()->create(['slug' => 'old']);

        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->put(route('admin.news.update', $post), ['title' => $post->title, 'slug' => 'new'])
            ->assertSessionHasNoErrors();

        expect($post->fresh()->slug)->toBe('new');
    });

    it('ignores slug changes once the post has been approved', function () {
        Notification::fake();
        $post = Post::factory()->draft()->create(['slug' => 'original']);
        app(TransitionPublishable::class)($post, PublishingTransition::Approve, userWithPermissions(Permission::PostsPublish));

        $this->actingAs(userWithPermissions(Permission::PostsPublish))
            ->put(route('admin.news.update', $post), ['title' => $post->title, 'content' => $post->content, 'slug' => 'changed'])
            ->assertSessionHasNoErrors();

        expect($post->fresh()->slug)->toBe('original');
    });

    it('replaces the cover image and deletes the old file', function () {
        Storage::disk('public')->put('posts/old.webp', 'old');
        $post = Post::factory()->draft()->create(['cover_image_path' => 'posts/old.webp']);

        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->put(route('admin.news.update', $post), ['title' => $post->title, 'cover_image' => UploadedFile::fake()->image('new.png')])
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('posts/old.webp');
        Storage::disk('public')->assertExists($post->fresh()->cover_image_path);
    });

    it('removes the cover image when asked', function () {
        Storage::disk('public')->put('posts/old.webp', 'old');
        $post = Post::factory()->draft()->create(['cover_image_path' => 'posts/old.webp']);

        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->put(route('admin.news.update', $post), ['title' => $post->title, 'remove_cover_image' => '1']);

        expect($post->fresh()->cover_image_path)->toBeNull();
        Storage::disk('public')->assertMissing('posts/old.webp');
    });

    it('keeps an approved post complete', function () {
        $post = Post::factory()->create();

        $this->actingAs(userWithPermissions(Permission::PostsPublish))
            ->put(route('admin.news.update', $post), ['title' => $post->title, 'content' => ''])
            ->assertSessionHasErrors(['content' => 'The content field is required.']);
    });
});

describe('preview', function () {
    it('renders Markdown without raw HTML or unsafe links', function () {
        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->postJson(route('admin.news.preview'), ['content' => '**Bold** <script>alert(1)</script> [x](javascript:alert(1))'])
            ->assertOk()
            ->assertJsonPath('html', fn (string $html) => str_contains($html, '<strong>Bold</strong>')
                && ! str_contains($html, '<script>')
                && ! str_contains($html, 'javascript:'));
    });
});

describe('destroy', function () {
    it('returns 403 for an approved post', function () {
        $this->actingAs(userWithPermissions(Permission::PostsEdit))
            ->delete(route('admin.news.destroy', Post::factory()->create()))
            ->assertForbidden();
    });
});
