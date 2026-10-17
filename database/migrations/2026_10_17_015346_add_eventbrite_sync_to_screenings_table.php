<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a per-screening capacity override and the state of the screening's Eventbrite event,
     * linking screenings to the events whose links were pasted in by hand.
     */
    public function up(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->unsignedInteger('capacity')->nullable()->after('child_price');
            $table->string('eventbrite_event_id')->nullable()->index()->after('eventbrite_url');
            $table->json('eventbrite_ticket_classes')->nullable()->after('eventbrite_event_id');
            $table->string('eventbrite_logo_id')->nullable()->after('eventbrite_ticket_classes');
            $table->string('eventbrite_logo_source')->nullable()->after('eventbrite_logo_id');
            $table->dateTime('eventbrite_published_at')->nullable()->after('eventbrite_logo_source');
            $table->string('eventbrite_sync_status')->nullable()->after('eventbrite_published_at');
            $table->text('eventbrite_sync_error')->nullable()->after('eventbrite_sync_status');
            $table->dateTime('eventbrite_synced_at')->nullable()->after('eventbrite_sync_error');
        });

        DB::table('screenings')
            ->whereNotNull('eventbrite_url')
            ->orderBy('id')
            ->each(function (object $screening) {
                if (preg_match('~/e/(?:[^/?#]*-)?(\d+)/?(?:[?#].*)?$~', $screening->eventbrite_url, $matches)) {
                    DB::table('screenings')->where('id', $screening->id)->update(['eventbrite_event_id' => $matches[1]]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('screenings', function (Blueprint $table) {
            $table->dropIndex(['eventbrite_event_id']);
            $table->dropColumn([
                'capacity',
                'eventbrite_event_id',
                'eventbrite_ticket_classes',
                'eventbrite_logo_id',
                'eventbrite_logo_source',
                'eventbrite_published_at',
                'eventbrite_sync_status',
                'eventbrite_sync_error',
                'eventbrite_synced_at',
            ]);
        });
    }
};
