<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VenueRequest;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VenueController extends Controller
{
    /**
     * List active venues, or archived venues when requested.
     */
    public function index(Request $request): Response
    {
        $archived = $request->boolean('archived');

        $venues = Venue::query()
            ->when($archived, fn ($query) => $query->onlyTrashed())
            ->withCount('screenings')
            ->orderBy('name')
            ->get(['id', 'name', 'address']);

        return Inertia::render('admin/venues/index', [
            'venues' => $venues,
            'archived' => $archived,
        ]);
    }

    /**
     * Show the form for creating a venue.
     */
    public function create(): Response
    {
        return Inertia::render('admin/venues/create');
    }

    /**
     * Create a venue.
     */
    public function store(VenueRequest $request): RedirectResponse
    {
        Venue::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Venue created.')]);

        return to_route('admin.venues.index');
    }

    /**
     * Show the form for editing a venue.
     */
    public function edit(Request $request, Venue $venue): Response
    {
        return Inertia::render('admin/venues/edit', [
            'venue' => [
                ...$venue->only(['id', 'name', 'address', 'capacity', 'notes']),
                'archived' => $venue->trashed(),
            ],
            'canForceDelete' => $request->user()->can('forceDelete', $venue),
        ]);
    }

    /**
     * Update a venue.
     */
    public function update(VenueRequest $request, Venue $venue): RedirectResponse
    {
        $venue->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Venue updated.')]);

        return to_route('admin.venues.index', ['archived' => $venue->trashed() ?: null]);
    }

    /**
     * Archive a venue so it can no longer be chosen for screenings.
     */
    public function destroy(Venue $venue): RedirectResponse
    {
        $venue->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Venue archived.')]);

        return to_route('admin.venues.index');
    }

    /**
     * Restore an archived venue.
     */
    public function restore(Venue $venue): RedirectResponse
    {
        $venue->restore();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Venue restored.')]);

        return to_route('admin.venues.index');
    }

    /**
     * Permanently delete a venue that no screening has used.
     */
    public function forceDestroy(Venue $venue): RedirectResponse
    {
        $venue->forceDelete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Venue deleted.')]);

        return to_route('admin.venues.index', ['archived' => true]);
    }
}
