<?php

namespace App\Http\Controllers;

use App\Jobs\RefreshEventbriteSales;
use App\Jobs\SyncEventbriteOrder;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EventbriteWebhookController extends Controller
{
    /**
     * Record the booking an Eventbrite order change belongs to, or recount the sales of the
     * screening an attendee change belongs to.
     *
     * Eventbrite does not sign webhooks, so the payload is only trusted to name an order or
     * event; the details themselves are always fetched from the API with the site's own token.
     */
    public function __invoke(Request $request, string $secret): Response
    {
        $expectedSecret = config('services.eventbrite.webhook_secret');

        abort_unless(EventbriteService::isConfigured() && filled($expectedSecret) && hash_equals($expectedSecret, $secret), 404);

        $apiUrl = (string) $request->input('api_url');
        $path = str_starts_with($apiUrl, config('services.eventbrite.base_url').'/')
            ? substr($apiUrl, strlen(config('services.eventbrite.base_url')))
            : '';

        if (preg_match('~^/orders/(\d+)/~', $path, $matches)) {
            SyncEventbriteOrder::dispatch($matches[1]);
        } elseif (preg_match('~^/events/(\d+)/~', $path, $matches)) {
            Screening::query()
                ->where('eventbrite_event_id', $matches[1])
                ->each(fn (Screening $screening) => RefreshEventbriteSales::dispatch($screening));
        }

        return response('');
    }
}
