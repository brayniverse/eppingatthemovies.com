<?php

namespace App\Console\Commands;

use App\Enums\EventbriteSyncStatus;
use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('eventbrite:publish-due')]
#[Description('Queue syncs that publish the Eventbrite events of screenings whose announce date has passed')]
class PublishDueEventbriteEvents extends Command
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
            ->visible()
            ->where('status', PublishingStatus::Approved)
            ->where('starts_at', '>', now())
            ->whereNotNull('eventbrite_event_id')
            ->whereNull('eventbrite_published_at')
            ->where('eventbrite_sync_status', EventbriteSyncStatus::Synced)
            ->each(fn (Screening $screening) => $screening->queueEventbriteSync());

        return self::SUCCESS;
    }
}
