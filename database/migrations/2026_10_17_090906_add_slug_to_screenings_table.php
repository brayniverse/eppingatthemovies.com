<?php

use App\Models\Screening;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the public URL slug, and give one to every screening already published, earliest first
     * so the first showing of a film keeps the plain slug.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
        });

        Screening::withTrashed()
            ->whereNotNull('title')
            ->whereIn('status', ['approved', 'cancelled'])
            ->orderBy('starts_at')
            ->orderBy('id')
            ->each(fn (Screening $screening) => $screening->assignSlug()->saveQuietly());
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
