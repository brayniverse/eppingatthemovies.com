<?php

namespace App\Listeners;

use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\NoPendingMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class SyncPermissionsAfterMigrating
{
    /**
     * Grant the admin role every permission after migrating up, so each deploy picks up new permissions.
     */
    public function handle(MigrationsEnded|NoPendingMigrations $event): void
    {
        if ($event->method !== 'up') {
            return;
        }

        if (! Schema::hasTable(config('permission.table_names.permissions'))) {
            return;
        }

        Artisan::call('permissions:sync');
    }
}
