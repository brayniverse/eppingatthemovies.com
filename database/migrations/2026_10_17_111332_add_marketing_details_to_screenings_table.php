<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the details promos give besides the film: when doors open, a note on the price and any
     * live accompaniment.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->unsignedSmallInteger('doors_open_minutes_before')->default(30)->after('starts_at');
            $table->string('price_note')->nullable()->after('child_price');
            $table->string('accompaniment')->nullable()->after('cast');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->dropColumn(['doors_open_minutes_before', 'price_note', 'accompaniment']);
        });
    }
};
