<?php

use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\EventbriteWebhookController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');
Route::get('news', [NewsController::class, 'index'])->name('news.index');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('volunteer', [VolunteerController::class, 'create'])->name('volunteer.create');
Route::post('volunteer', [VolunteerController::class, 'store'])->name('volunteer.store')->middleware('throttle:5,10');

Route::post('webhooks/eventbrite/{secret}', EventbriteWebhookController::class)
    ->name('webhooks.eventbrite')
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->middleware('throttle:120,1');

Route::middleware(['guest', 'signed'])->group(function () {
    Route::get('invitation/{user}', [InvitationController::class, 'show'])->name('invitation.show');
    Route::post('invitation/{user}', [InvitationController::class, 'store'])->name('invitation.store')->middleware('throttle:6,1');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
