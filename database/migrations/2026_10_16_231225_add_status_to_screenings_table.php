<?php

use App\Enums\PublishingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the publishing status, treating existing screenings as approved, and relax
     * the details a draft needs.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->string('status')->default(PublishingStatus::Draft->value)->index()->after('id');
            $table->dateTime('starts_at')->nullable()->change();
            $table->unsignedInteger('adult_price')->nullable()->change();
        });

        DB::table('screenings')->update(['status' => PublishingStatus::Approved->value]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
