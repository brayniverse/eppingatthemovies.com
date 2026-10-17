<?php

use App\Enums\SponsorEnquiryStatus;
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
        Schema::create('sponsor_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default(SponsorEnquiryStatus::New->value)->index();
            $table->string('name');
            $table->string('email');
            $table->string('organisation')->nullable();
            $table->string('phone')->nullable();
            $table->text('message');
            $table->text('notes')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsor_enquiries');
    }
};
