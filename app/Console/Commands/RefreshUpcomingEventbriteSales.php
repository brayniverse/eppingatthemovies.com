<?php

namespace App\Console\Commands;

use App\Enums\PublishingStatus;
use App\Jobs\RefreshEventbriteSales;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('eventbrite:refresh-sales')]
#[Description('Queue a recount of tickets sold for every upcoming screening on sale, in case a webhook was missed')]
class RefreshUpcomingEventbriteSales extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! EventbriteService::isConfigured()) {
            return self::SUCCESS;
        }

        Screening::query()
            ->where('status', PublishingStatus::Approved)
            ->where('starts_at', '>', now())
            ->whereNotNull('eventbrite_event_id')
            ->whereNotNull('eventbrite_published_at')
            ->each(fn (Screening $screening) => RefreshEventbriteSales::dispatch($screening));

        return self::SUCCESS;
    }
}
