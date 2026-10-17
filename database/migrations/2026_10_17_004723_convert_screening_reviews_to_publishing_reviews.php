<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Replace the screening-only history table with one shared by screenings and posts.
     */
    public function up(): void
    {
        Schema::create('publishing_reviews', function (Blueprint $table) {
            $table->id();
            $table->morphs('reviewable');
            $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete();
            $table->string('transition');
            $table->string('from_status');
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        DB::table('screening_reviews')->orderBy('id')->each(function (object $review) {
            DB::table('publishing_reviews')->insert([
                'reviewable_type' => 'screening',
                'reviewable_id' => $review->screening_id,
                'user_id' => $review->user_id,
                'transition' => $review->transition,
                'from_status' => $review->from_status,
                'to_status' => $review->to_status,
                'comment' => $review->comment,
                'created_at' => $review->created_at,
                'updated_at' => $review->updated_at,
            ]);
        });

        Schema::drop('screening_reviews');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('screening_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete();
            $table->string('transition');
            $table->string('from_status');
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        DB::table('publishing_reviews')->where('reviewable_type', 'screening')->orderBy('id')->each(function (object $review) {
            DB::table('screening_reviews')->insert([
                'screening_id' => $review->reviewable_id,
                'user_id' => $review->user_id,
                'transition' => $review->transition,
                'from_status' => $review->from_status,
                'to_status' => $review->to_status,
                'comment' => $review->comment,
                'created_at' => $review->created_at,
                'updated_at' => $review->updated_at,
            ]);
        });

        Schema::drop('publishing_reviews');
    }
};
