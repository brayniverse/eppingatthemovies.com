<?php

namespace App\Enums;

enum EventbriteSyncStatus: string
{
    case Pending = 'pending';
    case Synced = 'synced';
    case Failed = 'failed';

    /**
     * Get the human-readable name of the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Waiting to sync',
            self::Synced => 'Synced',
            self::Failed => 'Sync failed',
        };
    }
}
