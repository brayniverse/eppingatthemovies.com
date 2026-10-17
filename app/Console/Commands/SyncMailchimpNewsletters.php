<?php

namespace App\Console\Commands;

use App\Jobs\SyncNewsletterEditions;
use App\Services\MailchimpService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('mailchimp:sync-newsletters')]
#[Description('Queue an import of newsletter editions sent from Mailchimp since the last sync')]
class SyncMailchimpNewsletters extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (MailchimpService::canSyncEditions()) {
            SyncNewsletterEditions::dispatch();
        }

        return self::SUCCESS;
    }
}
