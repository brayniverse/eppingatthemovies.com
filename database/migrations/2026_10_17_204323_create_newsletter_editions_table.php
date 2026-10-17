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
        Schema::create('newsletter_editions', function (Blueprint $table) {
            $table->id();
            $table->string('mailchimp_campaign_id')->unique();
            $table->string('subject');
            $table->string('slug')->unique();
            $table->string('preview_text')->nullable();
            $table->dateTime('sent_at')->index();
            $table->longText('source_html');
            $table->longText('content_html');
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_editions');
    }
};
