<?php

namespace App\Console\Commands;

use App\Actions\Eventbrite\RecordEventbriteBooking;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('eventbrite:import-bookings')]
#[Description('Import every Eventbrite order for the screenings on Eventbrite as bookings, creating accounts for their buyers')]
class ImportEventbriteBookings extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(EventbriteService $eventbrite, RecordEventbriteBooking $recordBooking): int
    {
        if (! EventbriteService::isConfigured()) {
            $this->components->error('Set EVENTBRITE_TOKEN and EVENTBRITE_ORGANIZATION_ID first.');

            return self::FAILURE;
        }

        Screening::withTrashed()
            ->whereNotNull('eventbrite_event_id')
            ->orderBy('starts_at')
            ->each(function (Screening $screening) use ($eventbrite, $recordBooking) {
                $bookings = collect($eventbrite->eventOrders($screening->eventbrite_event_id))
                    ->map(fn (array $order) => $recordBooking($order, $screening))
                    ->filter();

                $this->components->twoColumnDetail($screening->publishingTitle(), "{$bookings->count()} bookings");
            });

        return self::SUCCESS;
    }
}
