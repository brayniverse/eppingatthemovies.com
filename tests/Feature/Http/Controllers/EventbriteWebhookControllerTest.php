<?php

use App\Jobs\RefreshEventbriteSales;
use App\Models\Screening;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    config(['services.eventbrite.webhook_secret' => 'hook-secret']);
});

it('recounts sales for the event an order was placed for', function () {
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite(['GET orders/555/' => ['id' => '555', 'event_id' => '1001']]);
    $screening = Screening::factory()->onEventbrite()->create();

    $this->post(route('webhooks.eventbrite', 'hook-secret'), [
        'api_url' => 'https://www.eventbriteapi.com/v3/orders/555/',
        'config' => ['action' => 'order.placed'],
    ])->assertOk();

    Queue::assertPushed(RefreshEventbriteSales::class, fn (RefreshEventbriteSales $job) => $job->screening->is($screening));
});

it('recounts sales for an attendee change without looking anything up', function () {
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite();
    $screening = Screening::factory()->onEventbrite()->create();

    $this->post(route('webhooks.eventbrite', 'hook-secret'), [
        'api_url' => 'https://www.eventbriteapi.com/v3/events/1001/attendees/77/',
    ])->assertOk();

    Queue::assertPushed(RefreshEventbriteSales::class, fn (RefreshEventbriteSales $job) => $job->screening->is($screening));
    Http::assertNothingSent();
});

it('ignores resources outside the Eventbrite API and events with no screening', function (string $apiUrl) {
    Queue::fake([RefreshEventbriteSales::class]);
    fakeEventbrite();
    Screening::factory()->onEventbrite()->create();

    $this->post(route('webhooks.eventbrite', 'hook-secret'), ['api_url' => $apiUrl])->assertOk();

    Queue::assertNotPushed(RefreshEventbriteSales::class);
    Http::assertNothingSent();
})->with([
    'another host' => ['https://attacker.example.com/v3/events/1001/attendees/77/'],
    'an unknown event' => ['https://www.eventbriteapi.com/v3/events/9999/attendees/77/'],
    'a test ping' => [''],
]);

it('returns 404 for the wrong secret', function () {
    fakeEventbrite();

    $this->post(route('webhooks.eventbrite', 'guess'), ['api_url' => 'https://www.eventbriteapi.com/v3/events/1001/attendees/77/'])
        ->assertNotFound();
});
