<?php

use App\Enums\Permission;
use App\Models\Sponsor;
use App\Models\SponsorEnquiry;
use App\Notifications\NewSponsorEnquiry;
use App\Notifications\SponsorEnquiryReceived;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Notification::fake();
});

it('shows the page with the visible sponsors', function () {
    Sponsor::query()->delete();
    Sponsor::factory()->create(['name' => 'Epping Bakery']);
    Sponsor::factory()->hidden()->create();

    $this->get(route('sponsor.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('sponsor')
            ->has('sponsors', 1)
            ->where('sponsors.0.name', 'Epping Bakery')
            ->where('submitted', false));
});

it('records the enquiry and emails the enquirer and the people who handle sponsorship', function () {
    $handler = userWithPermissions(Permission::SponsorEnquiriesManage);
    $bystander = userWithPermissions(Permission::ContentManage);

    $this->post(route('sponsor.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'organisation' => 'Analytical Engines Ltd',
        'phone' => '07700 900000',
        'message' => 'We would love to sponsor a screening.',
    ])
        ->assertRedirect(route('sponsor.create'))
        ->assertSessionHas('sponsor_enquiry_submitted', true);

    expect(SponsorEnquiry::sole())
        ->name->toBe('Ada Lovelace')
        ->email->toBe('ada@example.com')
        ->organisation->toBe('Analytical Engines Ltd')
        ->phone->toBe('07700 900000');

    Notification::assertSentTo(new AnonymousNotifiable, SponsorEnquiryReceived::class, fn ($notification, $channels, $notifiable) => array_key_exists('ada@example.com', $notifiable->routes['mail']));
    Notification::assertSentTo($handler, NewSponsorEnquiry::class);
    Notification::assertNotSentTo($bystander, NewSponsorEnquiry::class);
});

it('requires a name, a valid email and a message', function () {
    $this->post(route('sponsor.store'), ['email' => 'not-an-email'])
        ->assertSessionHasErrors(['name', 'email', 'message']);

    expect(SponsorEnquiry::count())->toBe(0);
});

it('pretends to accept, but ignores, submissions that fill in the honeypot', function () {
    $this->post(route('sponsor.store'), ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy now', 'website' => 'http://spam.example'])
        ->assertRedirect(route('sponsor.create'))
        ->assertSessionHas('sponsor_enquiry_submitted', true);

    expect(SponsorEnquiry::count())->toBe(0);
    Notification::assertNothingSent();
});

it('limits how often enquiries can be sent', function () {
    $details = ['name' => 'Ada', 'email' => 'ada@example.com', 'message' => 'Hello'];

    foreach (range(1, 5) as $attempt) {
        $this->post(route('sponsor.store'), $details)->assertRedirect();
    }

    $this->post(route('sponsor.store'), $details)->assertTooManyRequests();
});
