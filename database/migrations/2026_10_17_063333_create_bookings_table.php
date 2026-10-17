<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the bookings table, holding a copy of each Eventbrite order for a screening.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained()->cascadeOnDelete();
            $table->string('eventbrite_order_id')->unique();
            $table->string('email')->index();
            $table->string('name');
            $table->string('status');
            $table->unsignedInteger('ticket_quantity');
            $table->json('tickets');
            $table->dateTime('placed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
