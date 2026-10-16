<?php

use App\Models\Venue;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create a venue for each distinct screening location, then link screenings to it.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->foreignIdFor(Venue::class)->nullable()->after('starts_at')->constrained()->restrictOnDelete();
        });

        DB::table('screenings')
            ->whereNotNull('location')
            ->distinct()
            ->pluck('location')
            ->each(function (string $location) {
                $venueId = DB::table('venues')->insertGetId([
                    'name' => $location,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('screenings')->where('location', $location)->update(['venue_id' => $venueId]);
            });

        Schema::table('screenings', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->string('location')->nullable()->after('starts_at');
        });

        DB::table('venues')->orderBy('id')->each(function (object $venue) {
            DB::table('screenings')->where('venue_id', $venue->id)->update(['location' => $venue->name]);
        });

        Schema::table('screenings', function (Blueprint $table) {
            $table->dropConstrainedForeignIdFor(Venue::class);
        });
    }
};
