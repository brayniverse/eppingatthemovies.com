<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Add Epping Hall as the first venue.
     */
    public function up(): void
    {
        DB::table('venues')->insertOrIgnore([
            'name' => 'Epping Hall',
            'address' => "St John's Road\nEpping\nCM16 5JU",
            'capacity' => 70,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('venues')->where('name', 'Epping Hall')->delete();
    }
};
