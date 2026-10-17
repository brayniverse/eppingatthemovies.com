<?php

use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\Auth\NotMeController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SignInController;
use App\Http\Controllers\Auth\SignInLinkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventbriteWebhookController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');
Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', RobotsController::class)->name('robots');
Route::get('whats-on', [FilmController::class, 'upcoming'])->name('whats-on');
Route::get('films', [FilmController::class, 'index'])->name('films.index');
Route::get('films/{slug}', [FilmController::class, 'show'])->name('films.show');
Route::inertia('about', 'about')->name('about');
Route::inertia('faq', 'faq')->name('faq');
Route::inertia('visit', 'visit')->name('visit');
Route::get('news', [NewsController::class, 'index'])->name('news.index');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
Route::post('newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:5,10');
Route::get('newsletter/{slug}', [NewsletterController::class, 'show'])->name('newsletter.show');
Route::get('volunteer', [VolunteerController::class, 'create'])->name('volunteer.create');
Route::post('volunteer', [VolunteerController::class, 'store'])->name('volunteer.store')->middleware('throttle:5,10');
Route::get('sponsor', [SponsorController::class, 'create'])->name('sponsor.create');
Route::post('sponsor', [SponsorController::class, 'store'])->name('sponsor.store')->middleware('throttle:5,10');

Route::post('webhooks/eventbrite/{secret}', EventbriteWebhookController::class)
    ->name('webhooks.eventbrite')
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->middleware('throttle:120,1');

Route::middleware(['guest', 'signed'])->group(function () {
    Route::get('invitation/{user}', [InvitationController::class, 'show'])->name('invitation.show');
    Route::post('invitation/{user}', [InvitationController::class, 'store'])->name('invitation.store')->middleware('throttle:6,1');
});

Route::middleware('guest')->group(function () {
    Route::post('login/identify', [SignInController::class, 'store'])->name('login.identify')->middleware('throttle:sign-in');
    Route::get('login/password', [SignInController::class, 'password'])->name('login.password');
    Route::get('login/check-email', [SignInController::class, 'checkEmail'])->name('login.check-email');
    Route::post('login/link', [SignInLinkController::class, 'store'])->name('login.link.store')->middleware('throttle:sign-in');

    Route::get('register', [RegistrationController::class, 'create'])->name('register');
    Route::post('register', [RegistrationController::class, 'store'])->name('register.store')->middleware('throttle:sign-in');
});

Route::get('login/link/{user}/{hash}', [SignInLinkController::class, 'show'])->name('login.link.show')->middleware(['signed', 'throttle:sign-in']);

Route::middleware('signed')->group(function () {
    Route::get('login/not-me', [NotMeController::class, 'show'])->name('login.not-me');
    Route::post('login/not-me', [NotMeController::class, 'store'])->name('login.not-me.store')->middleware('throttle:sign-in');
});

Route::post('user/confirm-link', [SignInLinkController::class, 'confirm'])->name('password.confirm.link')->middleware(['auth', 'throttle:sign-in']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/admin.php';
