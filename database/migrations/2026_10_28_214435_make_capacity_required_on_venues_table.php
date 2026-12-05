<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Require every venue to have a capacity, so screenings can always inherit one.
     *
     * Epping Hall's capacity is known, so it is filled in; any other venue without one stops the
     * migration, so someone chooses a real number instead of a guess being written.
     */
    public function up(): void
    {
        DB::table('venues')
            ->where('name', 'Epping Hall')
            ->whereNull('capacity')
            ->update(['capacity' => 70]);

        $venuesWithoutCapacity = DB::table('venues')->whereNull('capacity')->pluck('name');

        if ($venuesWithoutCapacity->isNotEmpty()) {
            throw new RuntimeException(
                'Add a capacity to these venues before migrating: '.$venuesWithoutCapacity->implode(', ').'.'
            );
        }

        Schema::table('venues', function (Blueprint $table) {
            $table->unsignedInteger('capacity')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venues', function (Blueprint $table) {
            $table->unsignedInteger('capacity')->nullable()->change();
        });
    }
};
