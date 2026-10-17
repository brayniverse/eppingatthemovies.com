<?php

namespace App\Http\Controllers;

use App\Jobs\RefreshEventbriteSales;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EventbriteWebhookController extends Controller
{
    /**
     * Refresh the sales count of the screening an Eventbrite order or attendee belongs to.
     *
     * Eventbrite does not sign webhooks, so the payload is only trusted to name an order or
     * event; the count itself is always fetched from the API with the site's own token.
     */
    public function __invoke(Request $request, string $secret, EventbriteService $eventbrite): Response
    {
        $expectedSecret = config('services.eventbrite.webhook_secret');

        abort_unless(EventbriteService::isConfigured() && filled($expectedSecret) && hash_equals($expectedSecret, $secret), 404);

        $eventId = $this->eventId((string) $request->input('api_url'), $eventbrite);

        if ($eventId !== null) {
            Screening::query()
                ->where('eventbrite_event_id', $eventId)
                ->each(fn (Screening $screening) => RefreshEventbriteSales::dispatch($screening));
        }

        return response('');
    }

    /**
     * Find the event an API resource belongs to, looking orders up on Eventbrite.
     */
    private function eventId(string $apiUrl, EventbriteService $eventbrite): ?string
    {
        $path = str_starts_with($apiUrl, config('services.eventbrite.base_url').'/')
            ? substr($apiUrl, strlen(config('services.eventbrite.base_url')))
            : null;

        return match (true) {
            $path === null => null,
            (bool) preg_match('~^/events/(\d+)/~', $path, $matches) => $matches[1],
            (bool) preg_match('~^/orders/(\d+)/~', $path, $matches) => (string) $eventbrite->order($matches[1])['event_id'],
            default => null,
        };
    }
}
