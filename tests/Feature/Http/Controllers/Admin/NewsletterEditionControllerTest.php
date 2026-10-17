<?php

use App\Enums\Permission;
use App\Jobs\SyncNewsletterEditions;
use App\Models\NewsletterEdition;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;

it('lists every edition newest first, hidden ones included', function () {
    NewsletterEdition::factory()->create(['subject' => 'September', 'sent_at' => '2026-09-01']);
    NewsletterEdition::factory()->hidden()->create(['subject' => 'October', 'sent_at' => '2026-10-01']);

    $this->actingAs(userWithPermissions(Permission::NewsletterManage))
        ->get(route('admin.newsletter.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/newsletter/index')
            ->has('editions.data', 2)
            ->where('editions.data.0.subject', 'October')
            ->where('editions.data.0.is_hidden', true));
});

it('hides an edition from the public archive and shows it again', function () {
    $edition = NewsletterEdition::factory()->create();
    $manager = userWithPermissions(Permission::NewsletterManage);

    $this->actingAs($manager)
        ->put(route('admin.newsletter.update', $edition), ['is_hidden' => true])
        ->assertRedirect(route('admin.newsletter.index'));

    expect($edition->fresh()->is_hidden)->toBeTrue();

    $this->actingAs($manager)->put(route('admin.newsletter.update', $edition), ['is_hidden' => false]);

    expect($edition->fresh()->is_hidden)->toBeFalse();
});

it('requires a hidden flag', function () {
    $edition = NewsletterEdition::factory()->create();

    $this->actingAs(userWithPermissions(Permission::NewsletterManage))
        ->put(route('admin.newsletter.update', $edition), [])
        ->assertSessionHasErrors('is_hidden');
});

it('queues a sync from Mailchimp', function () {
    Queue::fake([SyncNewsletterEditions::class]);
    fakeMailchimp();

    $this->actingAs(userWithPermissions(Permission::NewsletterManage))
        ->post(route('admin.newsletter.sync.store'))
        ->assertRedirect(route('admin.newsletter.index'));

    Queue::assertPushed(SyncNewsletterEditions::class);
});

it('does not queue a sync until Mailchimp is set up', function () {
    Queue::fake([SyncNewsletterEditions::class]);
    config(['services.mailchimp.key' => null]);

    $this->actingAs(userWithPermissions(Permission::NewsletterManage))
        ->post(route('admin.newsletter.sync.store'))
        ->assertRedirect(route('admin.newsletter.index'));

    Queue::assertNotPushed(SyncNewsletterEditions::class);
});

it('returns 404 to users without newsletter.manage', function (string $method, string $route) {
    Queue::fake([SyncNewsletterEditions::class]);
    $edition = NewsletterEdition::factory()->create();

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->{$method}(route($route, $edition), ['is_hidden' => true])
        ->assertNotFound();

    expect($edition->fresh()->is_hidden)->toBeFalse();
    Queue::assertNotPushed(SyncNewsletterEditions::class);
})->with([
    ['get', 'admin.newsletter.index'],
    ['put', 'admin.newsletter.update'],
    ['post', 'admin.newsletter.sync.store'],
]);
