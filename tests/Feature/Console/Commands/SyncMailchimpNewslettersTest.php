<?php

use App\Jobs\SyncNewsletterEditions;
use Illuminate\Support\Facades\Queue;

it('queues a sync of newsletter editions', function () {
    Queue::fake([SyncNewsletterEditions::class]);
    fakeMailchimp();

    $this->artisan('mailchimp:sync-newsletters')->assertSuccessful();

    Queue::assertPushed(SyncNewsletterEditions::class);
});

it('does nothing until the newsletter folder is configured', function () {
    Queue::fake([SyncNewsletterEditions::class]);
    fakeMailchimp();
    config(['services.mailchimp.folder_id' => null]);

    $this->artisan('mailchimp:sync-newsletters')->assertSuccessful();

    Queue::assertNotPushed(SyncNewsletterEditions::class);
});
