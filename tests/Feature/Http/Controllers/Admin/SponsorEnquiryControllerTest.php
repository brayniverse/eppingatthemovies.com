<?php

use App\Enums\Permission;
use App\Enums\SponsorEnquiryStatus;
use App\Models\SponsorEnquiry;
use Inertia\Testing\AssertableInertia as Assert;

it('lists new enquiries oldest first', function () {
    SponsorEnquiry::factory()->create(['name' => 'Newer', 'created_at' => now()]);
    SponsorEnquiry::factory()->create(['name' => 'Older', 'created_at' => now()->subDay()]);
    SponsorEnquiry::factory()->closed()->create();

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->get(route('admin.sponsor-enquiries.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/sponsor-enquiries/index')
            ->has('enquiries.data', 2)
            ->where('enquiries.data.0.name', 'Older'));
});

it('filters by status', function () {
    SponsorEnquiry::factory()->create();
    SponsorEnquiry::factory()->contacted()->create(['name' => 'Called back']);

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->get(route('admin.sponsor-enquiries.index', ['status' => 'contacted']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('enquiries.data', 1)
            ->where('enquiries.data.0.name', 'Called back'));
});

it('shows an enquiry', function () {
    $enquiry = SponsorEnquiry::factory()->create(['message' => 'We sell popcorn']);

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->get(route('admin.sponsor-enquiries.show', $enquiry))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/sponsor-enquiries/show')
            ->where('enquiry.message', 'We sell popcorn'));
});

it('returns 404 to users without sponsor-enquiries.manage', function (string $method, string $route) {
    $enquiry = SponsorEnquiry::factory()->create();

    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->{$method}(route($route, $enquiry), ['status' => 'closed'])
        ->assertNotFound();

    $this->assertModelExists($enquiry);
})->with([
    ['get', 'admin.sponsor-enquiries.show'],
    ['put', 'admin.sponsor-enquiries.update'],
    ['delete', 'admin.sponsor-enquiries.destroy'],
]);

it('hides the list from users without sponsor-enquiries.manage', function () {
    $this->actingAs(userWithPermissions(Permission::ContentManage))
        ->get(route('admin.sponsor-enquiries.index'))
        ->assertNotFound();
});

it('updates the status and notes', function () {
    $enquiry = SponsorEnquiry::factory()->create();

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->put(route('admin.sponsor-enquiries.update', $enquiry), ['status' => 'contacted', 'notes' => 'Called on Tuesday'])
        ->assertRedirect(route('admin.sponsor-enquiries.show', $enquiry));

    expect($enquiry->fresh())
        ->status->toBe(SponsorEnquiryStatus::Contacted)
        ->notes->toBe('Called on Tuesday')
        ->closed_at->toBeNull();
});

it('records when an enquiry is closed and keeps that date on later saves', function () {
    $this->freezeTime();
    $enquiry = SponsorEnquiry::factory()->contacted()->create();
    $handler = userWithPermissions(Permission::SponsorEnquiriesManage);

    $this->actingAs($handler)->put(route('admin.sponsor-enquiries.update', $enquiry), ['status' => 'closed']);
    expect($enquiry->fresh()->closed_at->toDateTimeString())->toBe(now()->toDateTimeString());

    $this->travel(1)->week();
    $this->actingAs($handler)->put(route('admin.sponsor-enquiries.update', $enquiry), ['status' => 'closed', 'notes' => 'Went with someone else']);
    expect($enquiry->fresh()->closed_at->toDateTimeString())->toBe(now()->subWeek()->toDateTimeString());
});

it('clears the closed date when an enquiry is reopened', function () {
    $enquiry = SponsorEnquiry::factory()->closed()->create();

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->put(route('admin.sponsor-enquiries.update', $enquiry), ['status' => 'contacted']);

    expect($enquiry->fresh())
        ->status->toBe(SponsorEnquiryStatus::Contacted)
        ->closed_at->toBeNull();
});

it('rejects an unknown status', function () {
    $enquiry = SponsorEnquiry::factory()->create();

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->put(route('admin.sponsor-enquiries.update', $enquiry), ['status' => 'won'])
        ->assertSessionHasErrors('status');
});

it('deletes an enquiry', function () {
    $enquiry = SponsorEnquiry::factory()->create();

    $this->actingAs(userWithPermissions(Permission::SponsorEnquiriesManage))
        ->delete(route('admin.sponsor-enquiries.destroy', $enquiry))
        ->assertRedirect(route('admin.sponsor-enquiries.index'));

    $this->assertModelMissing($enquiry);
});
