<?php

namespace App\Actions\Eventbrite;

use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Validation\ValidationException;

class DeleteEventbriteEvent
{
    public function __construct(private readonly EventbriteService $eventbrite) {}

    /**
     * Delete the screening's Eventbrite event before the screening itself is deleted.
     *
     * @throws ValidationException when the event has sales or Eventbrite cannot be reached
     */
    public function __invoke(Screening $screening): void
    {
        if ($screening->eventbrite_event_id === null || ! EventbriteService::isConfigured()) {
            return;
        }

        try {
            if ($this->eventbrite->ticketsSold($screening->eventbrite_event_id) > 0) {
                throw ValidationException::withMessages([
                    'delete' => 'This screening has ticket sales on Eventbrite. Refund them on Eventbrite before deleting it.',
                ]);
            }

            $this->eventbrite->deleteEvent($screening->eventbrite_event_id);
        } catch (RequestException $exception) {
            if ($exception->response->notFound()) {
                return;
            }

            throw ValidationException::withMessages([
                'delete' => 'Eventbrite could not delete the event: '.EventbriteService::describeFailure($exception),
            ]);
        }
    }
}
