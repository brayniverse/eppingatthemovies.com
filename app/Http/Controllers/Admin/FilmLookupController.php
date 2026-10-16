<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TmdbService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilmLookupController extends Controller
{
    public function __construct(private TmdbService $tmdb) {}

    /**
     * Search TMDB for films matching the query.
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->string('query')->trim()->value();

        return response()->json([
            'results' => $query === '' ? [] : $this->tmdb->search($query),
        ]);
    }

    /**
     * Get a film's details so they can be copied into a screening.
     */
    public function show(int $tmdbId): JsonResponse
    {
        $film = $this->tmdb->getMovie($tmdbId);

        abort_if($film === null, 404);

        return response()->json(['film' => $film]);
    }
}
