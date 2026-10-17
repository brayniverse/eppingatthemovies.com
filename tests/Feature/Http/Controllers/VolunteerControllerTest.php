<?php

use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use App\Notifications\NewVolunteerApplications;
use App\Notifications\VolunteerApplicationReceived;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Notification::fake();
    VolunteerRole::query()->update(['is_visible' => false]);
});

it('lists only visible roles that are taking applications', function () {
    VolunteerRole::factory()->create(['title' => 'Usher']);
    VolunteerRole::factory()->notAcceptingApplications()->create();

    $this->get(route('volunteer.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('volunteer/apply')
            ->has('roles', 1)
            ->where('roles.0.title', 'Usher'));
});

it('creates a user without a password and one application per role for a new applicant', function () {
    [$usher, $bar] = VolunteerRole::factory()->count(2)->create();

    $this->post(route('volunteer.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '07700 900000',
        'roles' => [$usher->id, $bar->id],
        'message' => 'Free most Fridays',
    ])->assertRedirect(route('volunteer.create'));

    $user = User::firstWhere('email', 'ada@example.com');

    expect($user->password)->toBeNull()
        ->and($user->phone)->toBe('07700 900000')
        ->and(VolunteerApplication::where('user_id', $user->id)->pluck('volunteer_role_id')->sort()->values()->all())->toBe([$usher->id, $bar->id]);
});

it('emails the applicant and the volunteer coordinators', function () {
    $coordinator = userWithPermissions(Permission::VolunteersManage);
    $role = VolunteerRole::factory()->create();

    $this->post(route('volunteer.store'), ['name' => 'Ada', 'email' => 'ada@example.com', 'roles' => [$role->id]]);

    Notification::assertSentTo(User::firstWhere('email', 'ada@example.com'), VolunteerApplicationReceived::class);
    Notification::assertSentTo($coordinator, NewVolunteerApplications::class);
});

it('attaches a guest application to an existing user without changing their details', function () {
    $user = User::factory()->create(['name' => 'Real Name', 'phone' => null]);
    $role = VolunteerRole::factory()->create();

    $this->post(route('volunteer.store'), ['name' => 'Someone Else', 'email' => $user->email, 'phone' => '0123', 'roles' => [$role->id]]);

    expect($user->fresh())->name->toBe('Real Name')->phone->toBeNull()
        ->and(VolunteerApplication::sole())->user_id->toBe($user->id)->name->toBe('Someone Else');
});

it('attaches a guest application to an existing user whatever the case of the email', function () {
    $user = User::factory()->create(['email' => 'margaret@example.com']);
    $role = VolunteerRole::factory()->create();

    $this->post(route('volunteer.store'), ['name' => 'Margaret', 'email' => 'Margaret@Example.com', 'roles' => [$role->id]]);

    expect(User::count())->toBe(1)
        ->and(VolunteerApplication::sole()->user_id)->toBe($user->id);
});

it('uses the signed-in user rather than the submitted email', function () {
    $user = User::factory()->create();
    $role = VolunteerRole::factory()->create();

    $this->actingAs($user)->post(route('volunteer.store'), ['name' => $user->name, 'email' => 'other@example.com', 'roles' => [$role->id]]);

    expect(VolunteerApplication::sole()->user_id)->toBe($user->id);
    $this->assertDatabaseMissing('users', ['email' => 'other@example.com']);
});

it('silently skips roles the person already has a pending application for', function () {
    [$usher, $bar] = VolunteerRole::factory()->count(2)->create();
    $application = VolunteerApplication::factory()->for($usher)->create();

    $this->post(route('volunteer.store'), ['name' => 'Ada', 'email' => $application->user->email, 'roles' => [$usher->id, $bar->id]])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('volunteer_application_submitted', true);

    expect($usher->applications()->count())->toBe(1)
        ->and($bar->applications()->count())->toBe(1);
});

it('silently does nothing when the person already has every chosen role', function () {
    $role = VolunteerRole::factory()->create();
    $member = User::factory()->create();
    $role->members()->attach($member);

    $this->post(route('volunteer.store'), ['name' => 'Ada', 'email' => $member->email, 'roles' => [$role->id]])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('volunteer_application_submitted', true);

    expect(VolunteerApplication::count())->toBe(0);
    Notification::assertNothingSent();
});

it('rejects roles that are not taking applications', function () {
    $role = VolunteerRole::factory()->notAcceptingApplications()->create();

    $this->post(route('volunteer.store'), ['name' => 'Ada', 'email' => 'ada@example.com', 'roles' => [$role->id]])
        ->assertSessionHasErrors(['roles.0' => 'One of the roles you chose is no longer taking applications.']);
});

it('pretends to accept, but ignores, submissions that fill in the honeypot', function () {
    $role = VolunteerRole::factory()->create();

    $this->post(route('volunteer.store'), ['name' => 'Bot', 'email' => 'bot@example.com', 'roles' => [$role->id], 'website' => 'http://spam.example'])
        ->assertRedirect(route('volunteer.create'))
        ->assertSessionHas('volunteer_application_submitted', true);

    expect(VolunteerApplication::count())->toBe(0);
    $this->assertDatabaseMissing('users', ['email' => 'bot@example.com']);
});
