<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventIndexing
{
    /**
     * The public pages search engines may index. Every other page is kept out of search results,
     * so a new admin or account page can't leak into them by being forgotten here.
     *
     * @var list<string>
     */
    public const array INDEXABLE_ROUTES = [
        'home',
        'whats-on',
        'films.index',
        'films.show',
        'news.index',
        'news.show',
        'volunteer.create',
        'about',
        'faq',
        'visit',
    ];

    /**
     * Ask search engines not to index the response unless it is a public page.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->routeIs(self::INDEXABLE_ROUTES)) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
