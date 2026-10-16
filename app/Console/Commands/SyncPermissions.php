<?php

namespace App\Console\Commands;

use App\Enums\Permission as PermissionName;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Signature('permissions:sync')]
#[Description('Sync permissions with the Permission enum and grant them all to the admin role')]
class SyncPermissions extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(PermissionRegistrar $registrar): int
    {
        $names = array_column(PermissionName::cases(), 'value');

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'web');
        }

        Permission::query()
            ->where('guard_name', 'web')
            ->whereNotIn('name', $names)
            ->delete();

        Role::findOrCreate('admin', 'web')->syncPermissions($names);

        $registrar->forgetCachedPermissions();

        $this->components->info('Synced '.count($names).' permissions.');

        return self::SUCCESS;
    }
}
