<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the volunteer roles table, starting with the roles previously hard-coded on the homepage.
     */
    public function up(): void
    {
        Schema::create('volunteer_roles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('icon');
            $table->string('need')->nullable();
            $table->boolean('is_urgent')->default(false);
            $table->json('skills')->nullable();
            $table->string('commitment')->nullable();
            $table->text('blurb')->nullable();
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_accepting_applications')->default(true);
            $table->timestamps();
        });

        $roles = [
            ['title' => 'Projection & sound', 'icon' => 'projector', 'need' => '1 needed', 'is_urgent' => true, 'skills' => ['Comfortable with AV kit', 'Or willing to be trained'], 'commitment' => 'On the night, ~5 hrs', 'blurb' => "Set up and run the projector and sound. We'll show you the ropes alongside an experienced volunteer."],
            ['title' => 'Bar volunteer', 'icon' => 'wine', 'need' => 'Always welcome', 'is_urgent' => false, 'skills' => ['Personal Licence a plus, not required', 'Cash & card handling'], 'commitment' => '6:30–10:30pm on a screening day', 'blurb' => 'Pour wine and beer, restock during the film, count up after. Training given.'],
            ['title' => 'Social & marketing', 'icon' => 'megaphone', 'need' => '1–2 needed', 'is_urgent' => true, 'skills' => ['Instagram / Facebook posting', 'Canva or similar a plus'], 'commitment' => '1–2 hrs a month from home', 'blurb' => 'Help us reach more of Epping. Schedule the monthly post run, design the odd flyer.'],
            ['title' => 'Front of house', 'icon' => 'door-open', 'need' => 'Always welcome', 'is_urgent' => false, 'skills' => ['A friendly face', 'Happy to chat with strangers'], 'commitment' => '6:45–8pm on a screening day', 'blurb' => 'Welcome people in, scan tickets, hand out programmes. Easiest way to start.'],
            ['title' => 'Programming committee', 'icon' => 'film', 'need' => 'Open to enthusiasts', 'is_urgent' => false, 'skills' => ['You watch a lot of films', 'Will champion a title'], 'commitment' => 'One evening every two months', 'blurb' => 'Help pick what we screen next year. Bring titles, watch shortlists, vote.'],
            ['title' => 'Trustee · treasurer', 'icon' => 'landmark', 'need' => '1 needed', 'is_urgent' => true, 'skills' => ['Bookkeeping or finance background', 'Charity governance experience welcome'], 'commitment' => '~2 hrs a month + quarterly meeting', 'blurb' => 'Keep the books, file with the Charity Commission, sense-check our spend.'],
        ];

        foreach ($roles as $position => $role) {
            DB::table('volunteer_roles')->insert([
                ...$role,
                'skills' => json_encode($role['skills']),
                'position' => $position + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteer_roles');
    }
};
