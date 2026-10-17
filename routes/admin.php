<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FilmLookupController;
use App\Http\Controllers\Admin\NewsletterEditionController;
use App\Http\Controllers\Admin\NewsletterSyncController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PostTransitionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ScreeningController;
use App\Http\Controllers\Admin\ScreeningEventbriteSyncController;
use App\Http\Controllers\Admin\ScreeningTransitionController;
use App\Http\Controllers\Admin\SponsorController;
use App\Http\Controllers\Admin\SponsorEnquiryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserInvitationController;
use App\Http\Controllers\Admin\VenueController;
use App\Http\Controllers\Admin\VolunteerApplicationController;
use App\Http\Controllers\Admin\VolunteerController;
use App\Http\Controllers\Admin\VolunteerRoleController;
use App\Models\NewsletterEdition;
use App\Models\Post;
use App\Models\Screening;
use App\Models\Sponsor;
use App\Models\SponsorEnquiry;
use App\Models\User;
use App\Models\Venue;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminController::class)->name('index');

    Route::get('programme', [ScreeningController::class, 'index'])->name('programme.index')->can('viewAny', Screening::class);
    Route::get('programme/create', [ScreeningController::class, 'create'])->name('programme.create')->can('create', Screening::class);
    Route::post('programme', [ScreeningController::class, 'store'])->name('programme.store')->can('create', Screening::class);
    Route::get('programme/films', [FilmLookupController::class, 'index'])->name('programme.films.index')->can('lookUpFilms', Screening::class);
    Route::get('programme/films/{tmdbId}', [FilmLookupController::class, 'show'])->name('programme.films.show')->whereNumber('tmdbId')->can('lookUpFilms', Screening::class);
    Route::get('programme/{screening}', [ScreeningController::class, 'show'])->name('programme.show')->can('view', 'screening');
    Route::get('programme/{screening}/edit', [ScreeningController::class, 'edit'])->name('programme.edit')->can('update', 'screening');
    Route::put('programme/{screening}', [ScreeningController::class, 'update'])->name('programme.update')->can('update', 'screening');
    Route::delete('programme/{screening}', [ScreeningController::class, 'destroy'])->name('programme.destroy')->can('delete', 'screening');
    Route::post('programme/{screening}/eventbrite-sync', [ScreeningEventbriteSyncController::class, 'store'])->name('programme.eventbrite-sync.store')->can('update', 'screening');
    Route::post('programme/{screening}/transitions/{transition}', [ScreeningTransitionController::class, 'store'])->name('programme.transitions.store')->can('transition', ['screening', 'transition']);

    Route::get('news', [PostController::class, 'index'])->name('news.index')->can('viewAny', Post::class);
    Route::get('news/create', [PostController::class, 'create'])->name('news.create')->can('create', Post::class);
    Route::post('news', [PostController::class, 'store'])->name('news.store')->can('create', Post::class);
    Route::post('news/preview', [PostController::class, 'preview'])->name('news.preview')->can('preview', Post::class);
    Route::get('news/{post}', [PostController::class, 'show'])->name('news.show')->can('view', 'post');
    Route::get('news/{post}/edit', [PostController::class, 'edit'])->name('news.edit')->can('update', 'post');
    Route::put('news/{post}', [PostController::class, 'update'])->name('news.update')->can('update', 'post');
    Route::delete('news/{post}', [PostController::class, 'destroy'])->name('news.destroy')->can('delete', 'post');
    Route::post('news/{post}/transitions/{transition}', [PostTransitionController::class, 'store'])->name('news.transitions.store')->can('transition', ['post', 'transition']);

    Route::get('newsletter', [NewsletterEditionController::class, 'index'])->name('newsletter.index')->can('viewAny', NewsletterEdition::class);
    Route::post('newsletter/sync', [NewsletterSyncController::class, 'store'])->name('newsletter.sync.store')->can('sync', NewsletterEdition::class);
    Route::put('newsletter/{edition}', [NewsletterEditionController::class, 'update'])->name('newsletter.update')->can('update', 'edition');

    Route::get('volunteers', [VolunteerController::class, 'index'])->name('volunteers.index')->can('manageMembers', VolunteerRole::class);
    Route::get('volunteers/{volunteerRole}', [VolunteerController::class, 'show'])->name('volunteers.show')->can('manageMembers', 'volunteerRole');
    Route::post('volunteers/{volunteerRole}/members', [VolunteerController::class, 'storeMember'])->name('volunteers.members.store')->can('manageMembers', 'volunteerRole');
    Route::delete('volunteers/{volunteerRole}/members/{user}', [VolunteerController::class, 'destroyMember'])->name('volunteers.members.destroy')->can('manageMembers', 'volunteerRole');

    Route::get('applications', [VolunteerApplicationController::class, 'index'])->name('applications.index')->can('viewAny', VolunteerApplication::class);
    Route::get('applications/{application}', [VolunteerApplicationController::class, 'show'])->name('applications.show')->can('view', 'application');
    Route::post('applications/{application}/approve', [VolunteerApplicationController::class, 'approve'])->name('applications.approve')->can('decide', 'application');
    Route::post('applications/{application}/decline', [VolunteerApplicationController::class, 'decline'])->name('applications.decline')->can('decide', 'application');

    Route::get('sponsor-enquiries', [SponsorEnquiryController::class, 'index'])->name('sponsor-enquiries.index')->can('viewAny', SponsorEnquiry::class);
    Route::get('sponsor-enquiries/{enquiry}', [SponsorEnquiryController::class, 'show'])->name('sponsor-enquiries.show')->can('view', 'enquiry');
    Route::put('sponsor-enquiries/{enquiry}', [SponsorEnquiryController::class, 'update'])->name('sponsor-enquiries.update')->can('update', 'enquiry');
    Route::delete('sponsor-enquiries/{enquiry}', [SponsorEnquiryController::class, 'destroy'])->name('sponsor-enquiries.destroy')->can('delete', 'enquiry');

    Route::get('volunteer-roles', [VolunteerRoleController::class, 'index'])->name('volunteer-roles.index')->can('viewAny', VolunteerRole::class);
    Route::get('volunteer-roles/create', [VolunteerRoleController::class, 'create'])->name('volunteer-roles.create')->can('create', VolunteerRole::class);
    Route::post('volunteer-roles', [VolunteerRoleController::class, 'store'])->name('volunteer-roles.store')->can('create', VolunteerRole::class);
    Route::get('volunteer-roles/{volunteerRole}/edit', [VolunteerRoleController::class, 'edit'])->name('volunteer-roles.edit')->can('update', 'volunteerRole');
    Route::put('volunteer-roles/{volunteerRole}', [VolunteerRoleController::class, 'update'])->name('volunteer-roles.update')->can('update', 'volunteerRole');
    Route::post('volunteer-roles/{volunteerRole}/move', [VolunteerRoleController::class, 'move'])->name('volunteer-roles.move')->can('update', 'volunteerRole');
    Route::delete('volunteer-roles/{volunteerRole}', [VolunteerRoleController::class, 'destroy'])->name('volunteer-roles.destroy')->can('delete', 'volunteerRole');

    Route::get('sponsors', [SponsorController::class, 'index'])->name('sponsors.index')->can('viewAny', Sponsor::class);
    Route::get('sponsors/create', [SponsorController::class, 'create'])->name('sponsors.create')->can('create', Sponsor::class);
    Route::post('sponsors', [SponsorController::class, 'store'])->name('sponsors.store')->can('create', Sponsor::class);
    Route::get('sponsors/{sponsor}/edit', [SponsorController::class, 'edit'])->name('sponsors.edit')->can('update', 'sponsor');
    Route::put('sponsors/{sponsor}', [SponsorController::class, 'update'])->name('sponsors.update')->can('update', 'sponsor');
    Route::post('sponsors/{sponsor}/move', [SponsorController::class, 'move'])->name('sponsors.move')->can('update', 'sponsor');
    Route::delete('sponsors/{sponsor}', [SponsorController::class, 'destroy'])->name('sponsors.destroy')->can('delete', 'sponsor');

    Route::get('users', [UserController::class, 'index'])->name('users.index')->can('viewAny', User::class);
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')->can('create', User::class);
    Route::post('users', [UserController::class, 'store'])->name('users.store')->can('create', User::class);
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->can('update', 'user');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')->can('update', 'user');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->can('delete', 'user');
    Route::post('users/{user}/invitation', [UserInvitationController::class, 'store'])->name('users.invitation.store')->can('invite', 'user');

    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->can('viewAny', Role::class);
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->can('create', Role::class);
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->can('create', Role::class);
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->can('update', 'role');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->can('update', 'role');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->can('delete', 'role');

    Route::get('venues', [VenueController::class, 'index'])->name('venues.index')->can('viewAny', Venue::class);
    Route::get('venues/create', [VenueController::class, 'create'])->name('venues.create')->can('create', Venue::class);
    Route::post('venues', [VenueController::class, 'store'])->name('venues.store')->can('create', Venue::class);
    Route::get('venues/{venue}/edit', [VenueController::class, 'edit'])->name('venues.edit')->can('update', 'venue')->withTrashed();
    Route::put('venues/{venue}', [VenueController::class, 'update'])->name('venues.update')->can('update', 'venue')->withTrashed();
    Route::delete('venues/{venue}', [VenueController::class, 'destroy'])->name('venues.destroy')->can('delete', 'venue');
    Route::post('venues/{venue}/restore', [VenueController::class, 'restore'])->name('venues.restore')->can('restore', 'venue')->withTrashed();
    Route::delete('venues/{venue}/force', [VenueController::class, 'forceDestroy'])->name('venues.force-destroy')->can('forceDelete', 'venue')->withTrashed();
});
