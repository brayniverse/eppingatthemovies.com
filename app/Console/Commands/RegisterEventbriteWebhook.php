<?php

namespace App\Console\Commands;

use App\Services\EventbriteService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('eventbrite:register-webhook')]
#[Description('Ask Eventbrite to notify the site of orders, refunds and attendee changes')]
class RegisterEventbriteWebhook extends Command
{
    /**
     * The Eventbrite actions that change a booking or how many tickets are left.
     *
     * @var list<string>
     */
    private const array ACTIONS = ['order.placed', 'order.updated', 'order.refunded', 'attendee.updated'];

    /**
     * Execute the console command.
     */
    public function handle(EventbriteService $eventbrite): int
    {
        $secret = config('services.eventbrite.webhook_secret');

        if (! EventbriteService::isConfigured() || blank($secret)) {
            $this->components->error('Set EVENTBRITE_TOKEN, EVENTBRITE_ORGANIZATION_ID and EVENTBRITE_WEBHOOK_SECRET first.');

            return self::FAILURE;
        }

        $webhook = $eventbrite->createWebhook(route('webhooks.eventbrite', $secret), self::ACTIONS);

        $this->components->info("Registered Eventbrite webhook {$webhook['id']}.");

        return self::SUCCESS;
    }
}
