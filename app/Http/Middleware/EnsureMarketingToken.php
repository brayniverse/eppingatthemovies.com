<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMarketingToken
{
    /**
     * Let through only requests bearing the marketing token, so the Remotion project can read
     * screenings that are not yet public. Nothing gets through while no token is configured.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = config('services.marketing.token');

        abort_unless(filled($token) && is_string($request->bearerToken()) && hash_equals($token, $request->bearerToken()), 401);

        return $next($request);
    }
}
