<?php

use App\Enums\PublishingStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Give posts the publishing workflow, let drafts be saved without content, and keep
     * posts when their author is deleted.
     *
     * Existing posts with a publish date are treated as approved, announced from that date.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('status')->default(PublishingStatus::Draft->value)->index()->after('id');
            $table->renameColumn('published_at', 'visible_after');
            $table->renameColumn('image', 'cover_image_path');
            $table->renameColumn('description', 'summary');
            $table->dropForeign(['user_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->text('content')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        DB::table('posts')->whereNotNull('visible_after')->update(['status' => PublishingStatus::Approved->value]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['status']);
            $table->dropColumn('status');
            $table->renameColumn('visible_after', 'published_at');
            $table->renameColumn('cover_image_path', 'image');
            $table->renameColumn('summary', 'description');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
