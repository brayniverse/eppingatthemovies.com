<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Eventbrite\DeleteEventbriteEvent;
use App\Concerns\PresentsPublishingWorkflow;
use App\Enums\PublishingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScreeningRequest;
use App\Models\Screening;
use App\Models\Venue;
use App\Services\EventbriteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ScreeningController extends Controller
{
    use PresentsPublishingWorkflow;

    /**
     * List the programme, filtered by status and by upcoming or past.
     */
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(PublishingStatus::class)],
            'when' => ['nullable', Rule::in(['upcoming', 'past', 'all'])],
        ]);

        $status = $filters['status'] ?? null;
        $when = $filters['when'] ?? 'upcoming';

        $screenings = Screening::query()
            ->with('venue:id,name,capacity')
            ->when($status, fn ($query, string $status) => $query->where('status', $status))
            ->when($when === 'upcoming', fn ($query) => $query
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '>=', now()))
                ->orderByRaw('starts_at is null')
                ->orderBy('starts_at'))
            ->when($when === 'past', fn ($query) => $query->where('starts_at', '<', now())->orderByDesc('starts_at'))
            ->when($when === 'all', fn ($query) => $query->orderByDesc('starts_at'))
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Screening $screening) => [
                'id' => $screening->id,
                'title' => $screening->title,
                'status' => $screening->status,
                'status_label' => $screening->status->label(),
                'starts_at' => $this->displayTime($screening->starts_at),
                'visible_after' => $this->displayTime($screening->visible_after),
                'venue' => $screening->venue?->name,
                'tickets' => $screening->eventbrite_tickets_sold === null ? null : [
                    'sold' => $screening->eventbrite_tickets_sold,
                    'capacity' => $screening->ticket_capacity,
                ],
            ]);

        return Inertia::render('admin/programme/index', [
            'screenings' => $screenings,
            'filters' => ['status' => $status, 'when' => $when],
            'statuses' => collect(PublishingStatus::cases())->map(fn (PublishingStatus $status) => ['value' => $status->value, 'label' => $status->label()]),
            'canCreate' => $request->user()->can('create', Screening::class),
        ]);
    }

    /**
     * Show the form for creating a draft screening, starting with the default adult price and,
     * when there is only one active venue, that venue.
     */
    public function create(): Response
    {
        $venues = $this->venueOptions();

        return Inertia::render('admin/programme/create', [
            'venues' => $venues,
            'defaults' => [
                'adult_price' => $this->toPounds(Screening::DEFAULT_ADULT_PRICE),
                'venue_id' => count($venues) === 1 ? $venues[0]['id'] : null,
            ],
        ]);
    }

    /**
     * Create a draft screening.
     */
    public function store(ScreeningRequest $request): RedirectResponse
    {
        $screening = Screening::create($request->screeningAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Draft screening created.')]);

        return to_route('admin.programme.show', $screening);
    }

    /**
     * Show a screening with its history and the status changes the user can make.
     */
    public function show(Request $request, Screening $screening): Response
    {
        $screening->load('venue');
        $user = $request->user();

        return Inertia::render('admin/programme/show', [
            'screening' => [
                ...$this->formValues($screening),
                'id' => $screening->id,
                'status' => $screening->status,
                'status_label' => $screening->status->label(),
                'is_public' => $screening->isPublic(),
                'public_url' => $screening->isPublic() && $screening->slug !== null ? route('films.show', $screening->slug) : null,
                'venue' => $screening->venue?->only(['name', 'address', 'capacity']),
                'missing_details' => $screening->missingPublishingDetails(),
            ],
            'eventbrite' => [
                'url' => $screening->eventbrite_url,
                'dashboard_url' => $screening->eventbriteDashboardUrl(),
                'tickets_sold' => $screening->eventbrite_tickets_sold,
                'capacity' => $screening->ticket_capacity,
                'sync_status' => $screening->eventbrite_sync_status,
                'sync_status_label' => $screening->eventbrite_sync_status?->label(),
                'sync_error' => $screening->eventbrite_sync_error,
                'synced_at' => $this->displayTime($screening->eventbrite_synced_at),
                'can_sync' => EventbriteService::isConfigured() && $screening->shouldSyncToEventbrite(),
            ],
            'history' => $this->publishingHistory($screening),
            'transitions' => $this->availableTransitions($user, $screening),
            'can' => [
                'update' => $user->can('update', $screening),
                'delete' => $user->can('delete', $screening),
            ],
        ]);
    }

    /**
     * Show the form for editing a screening.
     */
    public function edit(Screening $screening): Response
    {
        return Inertia::render('admin/programme/edit', [
            'screening' => [
                ...$this->formValues($screening),
                'id' => $screening->id,
                'status' => $screening->status,
            ],
            'venues' => $this->venueOptions($screening),
        ]);
    }

    /**
     * Update a screening's details without changing its status.
     */
    public function update(ScreeningRequest $request, Screening $screening): RedirectResponse
    {
        $screening->update($request->screeningAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Screening updated.')]);

        return to_route('admin.programme.show', $screening);
    }

    /**
     * Delete a draft screening.
     */
    public function destroy(Screening $screening, DeleteEventbriteEvent $deleteEventbriteEvent): RedirectResponse
    {
        $deleteEventbriteEvent($screening);

        $screening->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Draft screening deleted.')]);

        return to_route('admin.programme.index');
    }

    /**
     * Get the screening's details in the shape the form uses: local times and prices in pounds.
     *
     * @return array<string, mixed>
     */
    private function formValues(Screening $screening): array
    {
        return [
            'title' => $screening->title,
            'tmdb_id' => $screening->tmdb_id,
            'imdb_id' => $screening->imdb_id,
            'starts_at' => $this->displayTime($screening->starts_at, 'Y-m-d\TH:i'),
            'doors_open_minutes_before' => $screening->doors_open_minutes_before,
            'venue_id' => $screening->venue_id,
            'adult_price' => $this->toPounds($screening->adult_price),
            'child_price' => $this->toPounds($screening->child_price),
            'price_note' => $screening->price_note,
            'capacity' => $screening->capacity,
            'visible_after' => $this->displayTime($screening->visible_after, 'Y-m-d\TH:i'),
            'director' => $screening->director,
            'year' => $screening->year,
            'runtime' => $screening->runtime,
            'certificate' => $screening->certificate,
            'synopsis' => $screening->synopsis,
            'cast' => $screening->cast ? implode(', ', $screening->cast) : null,
            'accompaniment' => $screening->accompaniment,
            'poster_url' => $screening->poster_url,
            'backdrop_url' => $screening->backdrop_url,
        ];
    }

    /**
     * Get the venues a screening can be held at: active venues, plus the screening's current venue if archived.
     *
     * @return list<array{id: int, name: string, capacity: int}>
     */
    private function venueOptions(?Screening $screening = null): array
    {
        return Venue::query()
            ->when($screening?->venue_id, fn ($query, int $venueId) => $query->withTrashed()->where(fn ($query) => $query
                ->whereNull('deleted_at')
                ->orWhere('id', $venueId)))
            ->orderBy('name')
            ->get(['id', 'name', 'capacity'])
            ->map(fn (Venue $venue) => ['id' => $venue->id, 'name' => $venue->name, 'capacity' => $venue->capacity])
            ->all();
    }

    private function toPounds(?int $pence): ?string
    {
        return $pence === null ? null : number_format($pence / 100, 2, '.', '');
    }
}
