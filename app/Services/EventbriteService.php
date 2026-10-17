<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Throwable;

/**
 * A thin client for the parts of the Eventbrite API v3 the site uses to sell tickets.
 */
class EventbriteService
{
    public function __construct(private readonly HttpFactory $http) {}

    /**
     * Determine whether the site has the credentials it needs to talk to Eventbrite.
     */
    public static function isConfigured(): bool
    {
        return filled(config('services.eventbrite.token')) && filled(config('services.eventbrite.organization_id'));
    }

    /**
     * Get a human-readable explanation of a failed Eventbrite call.
     */
    public static function describeFailure(Throwable $exception): string
    {
        if ($exception instanceof RequestException) {
            return $exception->response->json('error_description')
                ?? $exception->response->json('error')
                ?? "Eventbrite responded with status {$exception->response->status()}.";
        }

        return $exception->getMessage();
    }

    /**
     * @return array<string, mixed>
     */
    public function event(string $eventId): array
    {
        return $this->client()->get("events/{$eventId}/")->json();
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    public function createEvent(array $event): array
    {
        return $this->client()->post("organizations/{$this->organizationId()}/events/", ['event' => $event])->json();
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    public function updateEvent(string $eventId, array $event): array
    {
        return $this->client()->post("events/{$eventId}/", ['event' => $event])->json();
    }

    public function publishEvent(string $eventId): void
    {
        $this->client()->post("events/{$eventId}/publish/");
    }

    public function unpublishEvent(string $eventId): void
    {
        $this->client()->post("events/{$eventId}/unpublish/");
    }

    public function cancelEvent(string $eventId): void
    {
        $this->client()->post("events/{$eventId}/cancel/");
    }

    public function deleteEvent(string $eventId): void
    {
        $this->client()->delete("events/{$eventId}/");
    }

    /**
     * Replace the event's listing description with a single block of HTML.
     *
     * A new event may have no description yet, so a failed look-up of its version starts from zero.
     */
    public function setDescription(string $eventId, string $html): void
    {
        $current = $this->client(throw: false)->get("events/{$eventId}/structured_content/edit/");
        $currentVersion = $current->successful() ? (int) $current->json('page_version_number', 0) : 0;

        $this->client()->post('events/'.$eventId.'/structured_content/'.($currentVersion + 1).'/', [
            'modules' => [['type' => 'text', 'data' => ['body' => ['type' => 'text', 'text' => $html, 'alignment' => 'left']]]],
            'publish' => true,
            'purpose' => 'listing',
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function ticketClasses(string $eventId): array
    {
        return $this->client()->get("events/{$eventId}/ticket_classes/")->json('ticket_classes', []);
    }

    /**
     * Get the number of tickets sold for the event across all ticket classes.
     */
    public function ticketsSold(string $eventId): int
    {
        return (int) collect($this->ticketClasses($eventId))->sum('quantity_sold');
    }

    /**
     * Get an order along with its attendees, one per ticket.
     *
     * @return array<string, mixed>
     */
    public function order(string $orderId): array
    {
        return $this->client()->get("orders/{$orderId}/", ['expand' => 'attendees'])->json();
    }

    /**
     * Get every order placed for the event along with its attendees, following Eventbrite's pagination.
     *
     * @return list<array<string, mixed>>
     */
    public function eventOrders(string $eventId): array
    {
        $orders = [];
        $continuation = null;

        do {
            $page = $this->client()->get("events/{$eventId}/orders/", array_filter([
                'expand' => 'attendees',
                'continuation' => $continuation,
            ]))->json();

            array_push($orders, ...$page['orders'] ?? []);
            $continuation = $page['pagination']['continuation'] ?? null;
        } while (($page['pagination']['has_more_items'] ?? false) && $continuation !== null);

        return $orders;
    }

    /**
     * Ask Eventbrite to notify the URL whenever the given actions happen on the organisation's events.
     *
     * @param  list<string>  $actions
     * @return array<string, mixed>
     */
    public function createWebhook(string $endpointUrl, array $actions): array
    {
        return $this->client()->post("organizations/{$this->organizationId()}/webhooks/", [
            'endpoint_url' => $endpointUrl,
            'actions' => implode(',', $actions),
        ])->json();
    }

    /**
     * @param  array<string, mixed>  $ticketClass
     * @return array<string, mixed>
     */
    public function createTicketClass(string $eventId, array $ticketClass): array
    {
        return $this->client()->post("events/{$eventId}/ticket_classes/", ['ticket_class' => $ticketClass])->json();
    }

    /**
     * @param  array<string, mixed>  $ticketClass
     */
    public function updateTicketClass(string $eventId, string $ticketClassId, array $ticketClass): void
    {
        $this->client()->post("events/{$eventId}/ticket_classes/{$ticketClassId}/", ['ticket_class' => $ticketClass]);
    }

    /**
     * @param  array<string, mixed>  $venue
     * @return array<string, mixed>
     */
    public function createVenue(array $venue): array
    {
        return $this->client()->post("organizations/{$this->organizationId()}/venues/", ['venue' => $venue])->json();
    }

    /**
     * @param  array<string, mixed>  $venue
     */
    public function updateVenue(string $venueId, array $venue): void
    {
        $this->client()->post("venues/{$venueId}/", ['venue' => $venue]);
    }

    /**
     * Copy an image from a URL into Eventbrite as an event logo, returning its media ID.
     */
    public function uploadLogo(string $imageUrl): string
    {
        $image = $this->http->timeout(30)->get($imageUrl)->throw();
        $upload = $this->client()->get('media/upload/', ['type' => 'image-event-logo'])->json();

        $this->http
            ->timeout(30)
            ->asMultipart()
            ->attach($upload['file_parameter_name'], $image->body(), basename(parse_url($imageUrl, PHP_URL_PATH) ?: 'image.jpg'))
            ->post($upload['upload_url'], $upload['upload_data'])
            ->throw();

        return (string) $this->client()->post('media/upload/', ['upload_token' => $upload['upload_token']])->json('id');
    }

    private function organizationId(): string
    {
        return config('services.eventbrite.organization_id');
    }

    private function client(bool $throw = true): PendingRequest
    {
        return $this->http
            ->baseUrl(config('services.eventbrite.base_url'))
            ->withToken(config('services.eventbrite.token'))
            ->acceptJson()
            ->timeout(15)
            ->when($throw, fn (PendingRequest $request) => $request->throw());
    }
}
