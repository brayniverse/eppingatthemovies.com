<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    /**
     * List published news posts, newest first.
     */
    public function index(): Response
    {
        $posts = Post::visible()
            ->orderByDesc('visible_after')
            ->latest()
            ->paginate(10)
            ->through(fn (Post $post) => $this->summary($post));

        return Inertia::render('news/index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show a published news post.
     */
    public function show(string $slug): Response
    {
        $post = Post::visible()->where('slug', $slug)->firstOrFail();

        return Inertia::render('news/show', [
            'post' => [
                ...$this->summary($post),
                'content_html' => $post->contentHtml(),
                'published_at' => ($post->visible_after ?? $post->created_at)->toAtomString(),
            ],
        ]);
    }

    /**
     * @return array{slug: string, title: string, summary: string|null, cover_image_url: string|null, date: string}
     */
    public static function summary(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'title' => $post->title,
            'summary' => $post->summary,
            'cover_image_url' => $post->coverImageUrl(),
            'date' => ($post->visible_after ?? $post->created_at)->setTimezone(config('app.display_timezone'))->format('j F Y'),
        ];
    }
}
