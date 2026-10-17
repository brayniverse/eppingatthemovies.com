<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * List every public page for search engines.
     */
    public function __invoke(): Response
    {
        $pages = [
            ['url' => route('home'), 'lastModified' => null],
            ['url' => route('news.index'), 'lastModified' => null],
            ['url' => route('volunteer.create'), 'lastModified' => null],
            ...Post::visible()->orderByDesc('visible_after')->latest()->get()->map(fn (Post $post) => [
                'url' => route('news.show', $post->slug),
                'lastModified' => $post->updated_at,
            ]),
        ];

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml');
    }
}
