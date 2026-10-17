<?php

it('registers a webhook for the actions that change sales', function () {
    fakeEventbrite(['POST organizations/42/webhooks/' => ['id' => '9001']]);
    config(['services.eventbrite.webhook_secret' => 'hook-secret']);

    $this->artisan('eventbrite:register-webhook')
        ->expectsOutputToContain('Registered Eventbrite webhook 9001.')
        ->assertSuccessful();

    expect(sentToEventbrite('POST', 'organizations/42/webhooks/')->sole()->data())->toBe([
        'endpoint_url' => route('webhooks.eventbrite', 'hook-secret'),
        'actions' => 'order.placed,order.updated,order.refunded,attendee.updated',
    ]);
});

it('refuses to register without a webhook secret', function () {
    fakeEventbrite();

    $this->artisan('eventbrite:register-webhook')->assertFailed();
});
