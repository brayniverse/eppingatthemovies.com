<?php

use App\Models\NewsletterEdition;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

$member = 'lists/audience1/members/'.md5('ada@example.com');

it('lists visible editions, newest first', function () {
    NewsletterEdition::factory()->create(['subject' => 'September', 'sent_at' => '2026-09-01']);
    NewsletterEdition::factory()->create(['subject' => 'October', 'sent_at' => '2026-10-01']);
    NewsletterEdition::factory()->hidden()->create();

    $this->get(route('newsletter.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('newsletter/index')
            ->has('editions.data', 2)
            ->where('editions.data.0.subject', 'October')
            ->where('editions.data.1.subject', 'September'));
});

it('shows an edition by its slug', function () {
    NewsletterEdition::factory()->create(['slug' => 'october', 'content_html' => '<p>Jaws</p>']);

    $this->get(route('newsletter.show', 'october'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('newsletter/show')
            ->where('edition.content_html', '<p>Jaws</p>'));
});

it('returns 404 for hidden editions', function () {
    NewsletterEdition::factory()->hidden()->create(['slug' => 'october']);

    $this->get(route('newsletter.show', 'october'))->assertNotFound();
});

it('signs a new address up as pending and tags it as from the website', function () use ($member) {
    fakeMailchimp([
        "PUT {$member}" => ['status' => 'pending'],
        "POST {$member}/tags" => Http::response(status: 204),
    ]);

    $this->from(route('newsletter.index'))
        ->post(route('newsletter.store'), ['email' => 'Ada@Example.com'])
        ->assertRedirect(route('newsletter.index'))
        ->assertSessionHasNoErrors();

    expect(sentToMailchimp('PUT', $member)->sole()->data())->toBe(['email_address' => 'ada@example.com', 'status_if_new' => 'pending']);
    expect(sentToMailchimp('POST', "{$member}/tags")->sole()->data())->toBe(['tags' => [['name' => 'website', 'status' => 'active']]]);
    expect(sentToMailchimp('PATCH', $member))->toBeEmpty();
});

it('asks people who unsubscribed to confirm again', function () use ($member) {
    fakeMailchimp([
        "PUT {$member}" => ['status' => 'unsubscribed'],
        "PATCH {$member}" => ['status' => 'pending'],
        "POST {$member}/tags" => Http::response(status: 204),
    ]);

    $this->post(route('newsletter.store'), ['email' => 'ada@example.com'])->assertSessionHasNoErrors();

    expect(sentToMailchimp('PATCH', $member)->sole()->data())->toBe(['status' => 'pending']);
});

it('answers as if signed up when Mailchimp refuses the address', function () use ($member) {
    fakeMailchimp([
        "PUT {$member}" => Http::response(['title' => 'Forgotten Email Not Subscribed'], 400),
    ]);

    $this->post(route('newsletter.store'), ['email' => 'ada@example.com'])->assertSessionHasNoErrors();

    expect(sentToMailchimp('POST', "{$member}/tags"))->toBeEmpty();
});

it('asks people to try again later when Mailchimp is unavailable', function () use ($member) {
    fakeMailchimp([
        "PUT {$member}" => Http::response(status: 503),
    ]);

    $this->post(route('newsletter.store'), ['email' => 'ada@example.com'])
        ->assertSessionHasErrors(['email' => "We couldn't sign you up just now. Please try again later."]);
});

it('asks people to try again later when Mailchimp is not set up', function () {
    fakeMailchimp();
    config(['services.mailchimp.key' => null]);

    $this->post(route('newsletter.store'), ['email' => 'ada@example.com'])
        ->assertSessionHasErrors(['email' => "We couldn't sign you up just now. Please try again later."]);
});

it('requires a valid email address', function () {
    fakeMailchimp();

    $this->post(route('newsletter.store'), ['email' => 'not-an-email'])->assertSessionHasErrors('email');

    Http::assertNothingSent();
});

it('ignores signups from bots that fill in the honeypot', function () {
    fakeMailchimp();

    $this->post(route('newsletter.store'), ['email' => 'ada@example.com', 'website' => 'https://spam.example'])
        ->assertSessionHasNoErrors();

    Http::assertNothingSent();
});
