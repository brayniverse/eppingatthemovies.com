<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the number of tickets sold on Eventbrite and when it was last counted.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->unsignedInteger('eventbrite_tickets_sold')->nullable()->after('eventbrite_synced_at');
            $table->dateTime('eventbrite_sales_counted_at')->nullable()->after('eventbrite_tickets_sold');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->dropColumn(['eventbrite_tickets_sold', 'eventbrite_sales_counted_at']);
        });
    }
};
