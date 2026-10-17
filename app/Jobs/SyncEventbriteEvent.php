<?php

namespace App\Jobs;

use App\Actions\Eventbrite\SyncScreeningToEventbrite;
use App\Enums\EventbriteSyncStatus;
use App\Models\Screening;
use App\Services\EventbriteService;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Throwable;

class SyncEventbriteEvent implements ShouldBeUniqueUntilProcessing, ShouldQueue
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
     * @return list<object>
     */
    public function middleware(): array
    {
        return [(new WithoutOverlapping((string) $this->screening->id))->releaseAfter(30)];
    }

    /**
     * Sync the screening to its Eventbrite event and record the outcome.
     */
    public function handle(SyncScreeningToEventbrite $syncScreening): void
    {
        $syncScreening($this->screening);

        $this->screening->forceFill([
            'eventbrite_sync_status' => EventbriteSyncStatus::Synced,
            'eventbrite_sync_error' => null,
            'eventbrite_synced_at' => now(),
        ])->saveQuietly();
    }

    /**
     * Record why the sync failed so the programme team can see it and retry.
     */
    public function failed(Throwable $exception): void
    {
        $this->screening->forceFill([
            'eventbrite_sync_status' => EventbriteSyncStatus::Failed,
            'eventbrite_sync_error' => EventbriteService::describeFailure($exception),
        ])->saveQuietly();
    }
}
