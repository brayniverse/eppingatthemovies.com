<?php

namespace App\Jobs;

use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RefreshEventbriteSales implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120];

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Screening $screening) {}

    public function uniqueId(): string
    {
        return (string) $this->screening->id;
    }

    /**
     * Store the number of tickets sold for the screening's Eventbrite event.
     */
    public function handle(EventbriteService $eventbrite): void
    {
        if ($this->screening->eventbrite_event_id === null) {
            return;
        }

        $this->screening->forceFill([
            'eventbrite_tickets_sold' => $eventbrite->ticketsSold($this->screening->eventbrite_event_id),
            'eventbrite_sales_counted_at' => now(),
        ])->saveQuietly();
    }
}
