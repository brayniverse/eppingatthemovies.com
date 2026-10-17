<?php

use App\Models\SponsorEnquiry;
use App\Models\VolunteerApplication;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('model:prune', ['--model' => [SponsorEnquiry::class, VolunteerApplication::class]])->daily();
Schedule::command('eventbrite:publish-due')->everyMinute()->withoutOverlapping();
Schedule::command('mailchimp:sync-newsletters')->dailyAt('06:00')->timezone(config('app.display_timezone'));
Schedule::command('eventbrite:refresh-sales')->everyFifteenMinutes()->withoutOverlapping();
