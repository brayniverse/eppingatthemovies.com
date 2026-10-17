<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the sponsors table, starting with the sponsors previously hard-coded on the homepage.
     */
    public function up(): void
    {
        Schema::create('sponsors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('website_url')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $sponsors = [
            ['name' => 'Hammond and Smith', 'category' => 'Estate Agents'],
            ['name' => 'Home Instead', 'category' => 'Home Care'],
            ['name' => 'Epping Town Council', 'category' => null],
        ];

        foreach ($sponsors as $position => $sponsor) {
            DB::table('sponsors')->insert([...$sponsor, 'position' => $position + 1, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsors');
    }
};
