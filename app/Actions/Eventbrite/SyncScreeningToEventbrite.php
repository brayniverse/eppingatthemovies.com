<?php

namespace App\Actions\Eventbrite;

use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Services\EventbriteService;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Bring a screening's Eventbrite event in line with the screening.
 *
 * The site owns the event's name, description, times, venue, image, capacity and ticket
 * classes; anything else set on Eventbrite is left alone. The event is created once the
 * screening is approved, published once it is announced, and cancelled with the screening.
 */
class SyncScreeningToEventbrite
{
    public function __construct(
        private readonly EventbriteService $eventbrite,
        private readonly SyncVenueToEventbrite $syncVenue,
    ) {}

    /**
     * @throws RuntimeException when the screening is missing details the event needs
     */
    public function __invoke(Screening $screening): void
    {
        $event = $screening->eventbrite_event_id !== null ? $this->eventbrite->event($screening->eventbrite_event_id) : null;

        if ($screening->status === PublishingStatus::Cancelled) {
            if ($event !== null && $event['status'] !== 'canceled') {
                $this->eventbrite->cancelEvent($event['id']);
            }

            return;
        }

        if ($event !== null && $event['status'] === 'canceled') {
            $this->forgetEvent($screening);
            $event = null;
        }

        if ($event === null && ! $screening->shouldSyncToEventbrite()) {
            return;
        }

        $capacity = $screening->ticket_capacity ?? throw new RuntimeException('Add a capacity to the screening or its venue.');
        $details = $this->eventDetails($screening, $capacity);

        $event = $event === null
            ? $this->eventbrite->createEvent([...$details, 'locale' => 'en_GB'])
            : $this->eventbrite->updateEvent($event['id'], $details);

        $screening->forceFill(['eventbrite_event_id' => (string) $event['id'], 'eventbrite_url' => $event['url'] ?? $screening->eventbrite_url])->saveQuietly();

        $this->eventbrite->setDescription($event['id'], $this->description($screening));
        $this->syncTicketClasses($screening, $event['id'], $capacity);
        $this->syncPublication($screening, $event);
    }

    /**
     * Unlink a cancelled event; Eventbrite cannot revive one, so a reinstated screening gets a new event.
     */
    private function forgetEvent(Screening $screening): void
    {
        $screening->forceFill([
            'eventbrite_event_id' => null,
            'eventbrite_url' => null,
            'eventbrite_ticket_classes' => null,
            'eventbrite_published_at' => null,
        ])->saveQuietly();
    }

    /**
     * @return array<string, mixed>
     */
    private function eventDetails(Screening $screening, int $capacity): array
    {
        $startsAt = $screening->starts_at ?? throw new RuntimeException('Add a date and time.');
        $venue = $screening->venue ?? throw new RuntimeException('Add a venue.');
        $timezone = config('app.display_timezone');

        return array_filter([
            'name' => ['html' => e($screening->title)],
            'summary' => Str::limit($screening->synopsis ?? $screening->title, 137),
            'start' => ['timezone' => $timezone, 'utc' => $this->utc($startsAt)],
            'end' => ['timezone' => $timezone, 'utc' => $this->utc($startsAt->copy()->addMinutes($screening->runtime ? $screening->runtime + 30 : 180))],
            'currency' => 'GBP',
            'online_event' => false,
            'venue_id' => ($this->syncVenue)($venue),
            'capacity' => $capacity,
            'logo_id' => $this->logoId($screening),
            'organizer_id' => config('services.eventbrite.organizer_id'),
        ], fn (mixed $value) => $value !== null);
    }

    /**
     * Get the Eventbrite image for the backdrop, uploading it when the backdrop has changed.
     */
    private function logoId(Screening $screening): ?string
    {
        if (filled($screening->backdrop_url) && $screening->backdrop_url !== $screening->eventbrite_logo_source) {
            $screening->forceFill([
                'eventbrite_logo_id' => $this->eventbrite->uploadLogo($screening->backdrop_url),
                'eventbrite_logo_source' => $screening->backdrop_url,
            ])->saveQuietly();
        }

        return $screening->eventbrite_logo_id;
    }

    private function description(Screening $screening): string
    {
        $facts = array_filter([
            $screening->director ? "Directed by {$screening->director}" : null,
            $screening->year,
            $screening->certificate,
            $screening->runtime ? "{$screening->runtime} minutes" : null,
        ]);

        return collect([
            $screening->synopsis,
            $facts !== [] ? implode(' · ', $facts) : null,
            $screening->cast ? 'Starring '.implode(', ', $screening->cast) : null,
            $screening->accompaniment ? "With live accompaniment by {$screening->accompaniment}" : null,
            $screening->doors_open_at ? 'Doors open at '.$screening->doors_open_at->setTimezone(config('app.display_timezone'))->format('g:ia') : null,
            $screening->display_price_note,
        ])
            ->filter()
            ->whenEmpty(fn (Collection $paragraphs) => $paragraphs->push($screening->title))
            ->map(fn (string $paragraph) => '<p>'.e($paragraph).'</p>')
            ->implode('');
    }

    /**
     * Create or update the Adult and Child ticket classes. They go on sale only while the screening
     * is approved; a ticket class that has sold tickets is hidden rather than removed.
     */
    private function syncTicketClasses(Screening $screening, string $eventId, int $capacity): void
    {
        $existing = collect($this->eventbrite->ticketClasses($eventId))->keyBy('id');
        $ticketClassIds = array_filter($screening->eventbrite_ticket_classes ?? []) ?: $this->adoptTicketClasses($existing);
        $onSale = $screening->status === PublishingStatus::Approved;
        $adultPrice = $screening->adult_price ?? throw new RuntimeException('Add an adult price.');
        $childPrice = $screening->child_price ?: null;

        $wanted = [
            'adult' => ['name' => 'Adult', 'price' => $adultPrice, 'hidden' => ! $onSale],
            'child' => ['name' => 'Child', 'price' => $childPrice, 'hidden' => ! $onSale || $childPrice === null],
        ];

        foreach ($wanted as $key => $ticket) {
            $details = $this->ticketClassDetails($screening, $ticket, $capacity);
            $ticketClassId = $ticketClassIds[$key] ?? null;

            if ($ticketClassId !== null && $existing->has($ticketClassId)) {
                $this->eventbrite->updateTicketClass($eventId, $ticketClassId, $details);
            } elseif ($key === 'adult' || ! $ticket['hidden']) {
                $ticketClassIds[$key] = (string) $this->eventbrite->createTicketClass($eventId, $details)['id'];
            }
        }

        $screening->forceFill([
            'eventbrite_ticket_classes' => $ticketClassIds,
            'eventbrite_tickets_sold' => (int) $existing->sum('quantity_sold'),
            'eventbrite_sales_counted_at' => now(),
        ])->saveQuietly();
    }

    /**
     * Match the ticket classes of an event that was set up by hand: by name, or the only
     * ticket class as the adult ticket.
     *
     * @param  Collection<string, array<string, mixed>>  $existing
     * @return array<string, string>
     */
    private function adoptTicketClasses(Collection $existing): array
    {
        $byName = $existing->keyBy(fn (array $ticketClass) => Str::lower(trim($ticketClass['name'])));

        $ticketClassIds = array_filter([
            'adult' => $byName->get('adult')['id'] ?? null,
            'child' => $byName->get('child')['id'] ?? null,
        ]);

        $unmatched = $existing->except(array_values($ticketClassIds));

        if (! isset($ticketClassIds['adult']) && $unmatched->count() === 1) {
            $ticketClassIds['adult'] = $unmatched->keys()->first();
        }

        return array_map('strval', $ticketClassIds);
    }

    /**
     * @param  array{name: string, price: int|null, hidden: bool}  $ticket
     * @return array<string, mixed>
     */
    private function ticketClassDetails(Screening $screening, array $ticket, int $capacity): array
    {
        $price = match (true) {
            $ticket['price'] === null => [],
            $ticket['price'] === 0 => ['free' => true],
            default => ['free' => false, 'cost' => 'GBP,'.$ticket['price'], 'include_fee' => true],
        };

        return [
            'name' => $ticket['name'],
            'capacity' => $capacity,
            'hidden' => $ticket['hidden'],
            'sales_end' => $this->utc($screening->starts_at),
            ...$price,
        ];
    }

    /**
     * Publish the event once the screening is announced, and take it down when the screening is
     * unpublished. An event with sales cannot be unpublished, so its hidden tickets stop sales instead.
     *
     * @param  array<string, mixed>  $event
     */
    private function syncPublication(Screening $screening, array $event): void
    {
        $isLive = in_array($event['status'] ?? null, ['live', 'started'], true);

        if ($screening->status === PublishingStatus::Approved) {
            if (! $screening->isPublic()) {
                return;
            }

            if (! $isLive) {
                $this->eventbrite->publishEvent($event['id']);
            }

            $screening->forceFill(['eventbrite_published_at' => $screening->eventbrite_published_at ?? now()])->saveQuietly();

            return;
        }

        if ($isLive && $screening->eventbrite_tickets_sold === 0) {
            $this->eventbrite->unpublishEvent($event['id']);
        }

        $screening->forceFill(['eventbrite_published_at' => null])->saveQuietly();
    }

    private function utc(CarbonInterface $time): string
    {
        return $time->copy()->utc()->format('Y-m-d\TH:i:s\Z');
    }
}
