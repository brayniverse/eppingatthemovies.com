<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->string('imdb_id')->nullable();
            $table->unsignedInteger('tmdb_id')->nullable();
            $table->dateTime('starts_at');
            $table->string('location');
            $table->unsignedInteger('adult_price');
            $table->unsignedInteger('child_price');
            $table->timestamp('visible_after')->nullable();
            $table->string('title')->nullable();
            $table->string('director')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->unsignedSmallInteger('runtime')->nullable();
            $table->string('certificate')->nullable();
            $table->text('synopsis')->nullable();
            $table->json('cast')->nullable();
            $table->string('poster_url')->nullable();
            $table->string('backdrop_url')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};
