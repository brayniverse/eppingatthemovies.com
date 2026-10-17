<?php

namespace App\Jobs;

use App\Actions\Eventbrite\RecordEventbriteBooking;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncEventbriteOrder implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120];

    public function __construct(public string $orderId) {}

    public function uniqueId(): string
    {
        return $this->orderId;
    }

    /**
     * Record the order as a booking for its screening and recount the screening's sales.
     */
    public function handle(EventbriteService $eventbrite, RecordEventbriteBooking $recordBooking): void
    {
        $order = $eventbrite->order($this->orderId);
        $screening = Screening::firstWhere('eventbrite_event_id', (string) $order['event_id']);

        if ($screening === null) {
            return;
        }

        $recordBooking($order, $screening);

        RefreshEventbriteSales::dispatch($screening);
    }
}
