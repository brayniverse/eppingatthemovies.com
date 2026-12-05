<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Undo the migration and return it, so each test starts with nullable venue capacities.
 */
function capacityRequiredMigration(): Migration
{
    $migration = require database_path('migrations/2026_10_28_214435_make_capacity_required_on_venues_table.php');
    $migration->down();
    DB::table('venues')->delete();

    return $migration;
}

function insertVenue(string $name, ?int $capacity): void
{
    DB::table('venues')->insert([
        'name' => $name,
        'address' => 'High Street',
        'capacity' => $capacity,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

it('gives Epping Hall its capacity of 70 before requiring one', function () {
    $migration = capacityRequiredMigration();
    insertVenue('Epping Hall', null);
    insertVenue('Town Hall', 120);

    $migration->up();

    expect(DB::table('venues')->pluck('capacity', 'name')->all())
        ->toBe(['Epping Hall' => 70, 'Town Hall' => 120]);
});

it('refuses to migrate while another venue has no capacity', function () {
    $migration = capacityRequiredMigration();
    insertVenue('Epping Hall', null);
    insertVenue('Town Hall', null);

    expect(fn () => $migration->up())
        ->toThrow(RuntimeException::class, 'Add a capacity to these venues before migrating: Town Hall.');
});
