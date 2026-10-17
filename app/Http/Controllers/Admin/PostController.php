<?php

namespace App\Http\Controllers\Admin;

use App\Actions\StoreUploadedImage;
use App\Concerns\PresentsPublishingWorkflow;
use App\Enums\PublishingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    use PresentsPublishingWorkflow;

    public function __construct(private StoreUploadedImage $storeUploadedImage) {}

    /**
     * List news posts, newest first, optionally filtered by status.
     */
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_column([PublishingStatus::Draft, PublishingStatus::InReview, PublishingStatus::Approved], 'value'))],
        ]);

        $posts = Post::query()
            ->with('author:id,name')
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Post $post) => [
                'id' => $post->id,
                'title' => $post->title,
                'status' => $post->status,
                'status_label' => $post->status->label(),
                'author' => $post->author?->name ?? 'Deleted user',
                'visible_after' => $this->displayTime($post->visible_after),
                'updated_at' => $this->displayTime($post->updated_at, 'j M Y'),
            ]);

        return Inertia::render('admin/news/index', [
            'posts' => $posts,
            'filters' => ['status' => $filters['status'] ?? null],
            'canCreate' => $request->user()->can('create', Post::class),
        ]);
    }

    /**
     * Show the form for writing a draft post.
     */
    public function create(): Response
    {
        return Inertia::render('admin/news/create');
    }

    /**
     * Create a draft post, written by the current user.
     */
    public function store(PostRequest $request): RedirectResponse
    {
        $attributes = $request->postAttributes();

        $post = Post::create([
            ...$attributes,
            'slug' => $attributes['slug'] ?? Post::uniqueSlugFor($attributes['title']),
            'user_id' => $request->user()->id,
            'cover_image_path' => $request->hasFile('cover_image')
                ? ($this->storeUploadedImage)($request->file('cover_image'), 'posts')
                : null,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Draft post created.')]);

        return to_route('admin.news.show', $post);
    }

    /**
     * Show a post with its history and the status changes the user can make.
     */
    public function show(Request $request, Post $post): Response
    {
        $user = $request->user();

        return Inertia::render('admin/news/show', [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'summary' => $post->summary,
                'content_html' => $post->contentHtml(),
                'cover_image_url' => $post->coverImageUrl(),
                'status' => $post->status,
                'status_label' => $post->status->label(),
                'is_public' => $post->isPublic(),
                'visible_after' => $this->displayTime($post->visible_after),
                'public_url' => route('news.show', $post->slug),
                'author' => $post->author?->name ?? 'Deleted user',
                'missing_details' => $post->missingPublishingDetails(),
            ],
            'history' => $this->publishingHistory($post),
            'transitions' => $this->availableTransitions($user, $post),
            'can' => [
                'update' => $user->can('update', $post),
                'delete' => $user->can('delete', $post),
            ],
        ]);
    }

    /**
     * Show the form for editing a post.
     */
    public function edit(Post $post): Response
    {
        return Inertia::render('admin/news/edit', [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'slug_locked' => $post->hasBeenApproved(),
                'summary' => $post->summary,
                'content' => $post->content,
                'visible_after' => $this->displayTime($post->visible_after, 'Y-m-d\TH:i'),
                'cover_image_url' => $post->coverImageUrl(),
                'status' => $post->status,
            ],
        ]);
    }

    /**
     * Update a post's content without changing its status.
     */
    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->fill($request->postAttributes());

        if ($request->hasFile('cover_image') || $request->boolean('remove_cover_image')) {
            $this->deleteCoverImage($post);
            $post->cover_image_path = $request->hasFile('cover_image')
                ? ($this->storeUploadedImage)($request->file('cover_image'), 'posts')
                : null;
        }

        $post->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Post updated.')]);

        return to_route('admin.news.show', $post);
    }

    /**
     * Delete a draft post.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Draft post deleted.')]);

        return to_route('admin.news.index');
    }

    /**
     * Render Markdown exactly as the public page will.
     */
    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate(['content' => ['nullable', 'string', 'max:50000']]);

        return response()->json(['html' => Post::renderMarkdown($validated['content'] ?? '')]);
    }

    private function deleteCoverImage(Post $post): void
    {
        if ($post->cover_image_path) {
            Storage::disk(config('filesystems.media_disk'))->delete($post->cover_image_path);
        }
    }
}
