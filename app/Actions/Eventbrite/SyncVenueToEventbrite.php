<?php

namespace App\Actions\Eventbrite;

use App\Models\Venue;
use App\Services\EventbriteService;

class SyncVenueToEventbrite
{
    public function __construct(private readonly EventbriteService $eventbrite) {}

    /**
     * Create or update the venue on Eventbrite, returning its Eventbrite venue ID.
     */
    public function __invoke(Venue $venue): string
    {
        $details = ['name' => $venue->name, 'address' => $this->address($venue)];

        if ($venue->eventbrite_venue_id !== null) {
            $this->eventbrite->updateVenue($venue->eventbrite_venue_id, $details);

            return $venue->eventbrite_venue_id;
        }

        $venueId = (string) $this->eventbrite->createVenue($details)['id'];

        $venue->forceFill(['eventbrite_venue_id' => $venueId])->saveQuietly();

        return $venueId;
    }

    /**
     * Split the free-text address into Eventbrite's fields: the first line, any middle lines,
     * the town (the line before the postcode) and a trailing UK postcode.
     *
     * @return array{address_1: string, address_2?: string, city?: string, postal_code?: string, country: string}
     */
    private function address(Venue $venue): array
    {
        $lines = collect(preg_split('/\R|,/', (string) $venue->address))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values();

        $postcode = preg_match('/^[A-Z]{1,2}\d[A-Z\d]? ?\d[A-Z]{2}$/i', (string) $lines->last()) ? $lines->pop() : null;

        $address = ['address_1' => $lines->shift() ?? $venue->name];

        if ($lines->isNotEmpty()) {
            $address['city'] = $lines->pop();
        }

        if ($lines->isNotEmpty()) {
            $address['address_2'] = $lines->implode(', ');
        }

        if ($postcode !== null) {
            $address['postal_code'] = strtoupper($postcode);
        }

        return [...$address, 'country' => 'GB'];
    }
}
