<?php

namespace App\Http\Controllers;

use App\Models\NewsletterEdition;
use App\Models\Post;
use App\Models\Screening;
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
            ['url' => route('whats-on'), 'lastModified' => null],
            ['url' => route('films.index'), 'lastModified' => null],
            ['url' => route('news.index'), 'lastModified' => null],
            ['url' => route('newsletter.index'), 'lastModified' => null],
            ['url' => route('volunteer.create'), 'lastModified' => null],
            ['url' => route('sponsor.create'), 'lastModified' => null],
            ['url' => route('visit'), 'lastModified' => null],
            ['url' => route('faq'), 'lastModified' => null],
            ['url' => route('about'), 'lastModified' => null],
            ...Screening::visible()->whereNotNull('slug')->orderByDesc('starts_at')->get()->map(fn (Screening $screening) => [
                'url' => route('films.show', $screening->slug),
                'lastModified' => $screening->updated_at,
            ]),
            ...Post::visible()->orderByDesc('visible_after')->latest()->get()->map(fn (Post $post) => [
                'url' => route('news.show', $post->slug),
                'lastModified' => $post->updated_at,
            ]),
            ...NewsletterEdition::visible()->orderByDesc('sent_at')->get(['slug', 'updated_at'])->map(fn (NewsletterEdition $edition) => [
                'url' => route('newsletter.show', $edition->slug),
                'lastModified' => $edition->updated_at,
            ]),
        ];

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml');
    }
}
