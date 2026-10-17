<?php

namespace App\Jobs;

use App\Actions\Newsletter\CleanNewsletterHtml;
use App\Models\NewsletterEdition;
use App\Services\MailchimpService;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class SyncNewsletterEditions implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * The first sync imports every past edition, which takes one request each.
     */
    public int $timeout = 300;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300];

    /**
     * Import sent campaigns from the newsletter folder that are not in the archive yet.
     *
     * Editions already imported are left alone, even if the campaign has since been moved or
     * deleted in Mailchimp, so their public pages keep working.
     */
    public function handle(MailchimpService $mailchimp, CleanNewsletterHtml $cleanNewsletterHtml): void
    {
        $campaigns = collect($mailchimp->sentNewsletterCampaigns());

        $imported = NewsletterEdition::whereIn('mailchimp_campaign_id', $campaigns->pluck('id'))->pluck('mailchimp_campaign_id');

        $campaigns
            ->reject(fn (array $campaign) => $imported->contains($campaign['id']))
            ->each(function (array $campaign) use ($mailchimp, $cleanNewsletterHtml) {
                $subject = trim($campaign['settings']['subject_line'] ?? '') ?: 'Newsletter';
                $sentAt = Carbon::parse($campaign['send_time']);
                $sourceHtml = $mailchimp->campaignArchiveHtml($campaign['id']);

                NewsletterEdition::create([
                    'mailchimp_campaign_id' => $campaign['id'],
                    'subject' => $subject,
                    'slug' => NewsletterEdition::uniqueSlugFor($subject, $sentAt),
                    'preview_text' => trim($campaign['settings']['preview_text'] ?? '') ?: null,
                    'sent_at' => $sentAt,
                    'source_html' => $sourceHtml,
                    'content_html' => $cleanNewsletterHtml($sourceHtml),
                ]);
            });
    }
}
