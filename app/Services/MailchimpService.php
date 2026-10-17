<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * A thin client for the parts of the Mailchimp Marketing API v3 the site uses: signing people up
 * to the newsletter and reading back the editions that have been sent.
 */
class MailchimpService
{
    /**
     * How many campaigns to ask for per page.
     */
    private const int PAGE_SIZE = 100;

    public function __construct(private readonly HttpFactory $http) {}

    /**
     * Determine whether the site has the credentials it needs to sign people up to the audience.
     */
    public static function isConfigured(): bool
    {
        return filled(config('services.mailchimp.key')) && filled(config('services.mailchimp.audience_id'));
    }

    /**
     * Determine whether the site knows which campaign folder holds the newsletter editions.
     */
    public static function canSyncEditions(): bool
    {
        return self::isConfigured() && filled(config('services.mailchimp.folder_id'));
    }

    /**
     * Sign someone up to the audience and tag where they came from.
     *
     * New addresses are added as pending, so Mailchimp sends the double opt-in email. Existing
     * subscribers are left as they are, and anyone who unsubscribed is asked to confirm again.
     * Mailchimp refuses some addresses outright (ones it thinks are fake, or that asked to be
     * forgotten); those are logged rather than reported back, so the form gives nothing away.
     */
    public function subscribe(string $email, string $tag): void
    {
        $email = Str::lower($email);
        $memberPath = "lists/{$this->audienceId()}/members/".md5($email);

        $response = $this->client(throw: false)->put($memberPath, [
            'email_address' => $email,
            'status_if_new' => 'pending',
        ]);

        if ($response->badRequest()) {
            Log::warning('Mailchimp refused a newsletter signup.', ['title' => $response->json('title'), 'detail' => $response->json('detail')]);

            return;
        }

        $response->throw();

        if ($response->json('status') === 'unsubscribed') {
            $this->client()->patch($memberPath, ['status' => 'pending']);
        }

        $this->client()->post("{$memberPath}/tags", ['tags' => [['name' => $tag, 'status' => 'active']]]);
    }

    /**
     * Get every sent campaign in the newsletter folder, oldest first, following Mailchimp's pagination.
     *
     * @return list<array{id: string, send_time: string, settings: array{subject_line?: string, preview_text?: string}}>
     */
    public function sentNewsletterCampaigns(): array
    {
        $campaigns = [];
        $offset = 0;

        do {
            $page = $this->client()->get('campaigns', [
                'status' => 'sent',
                'folder_id' => config('services.mailchimp.folder_id'),
                'sort_field' => 'send_time',
                'sort_dir' => 'ASC',
                'count' => self::PAGE_SIZE,
                'offset' => $offset,
                'fields' => 'total_items,campaigns.id,campaigns.send_time,campaigns.settings.subject_line,campaigns.settings.preview_text',
            ])->json();

            array_push($campaigns, ...$page['campaigns'] ?? []);
            $offset += self::PAGE_SIZE;
        } while ($offset < ($page['total_items'] ?? 0));

        return $campaigns;
    }

    /**
     * Get the public archive version of a campaign's HTML, falling back to the HTML that was sent.
     */
    public function campaignArchiveHtml(string $campaignId): string
    {
        $content = $this->client()->get("campaigns/{$campaignId}/content", ['fields' => 'archive_html,html'])->json();

        return $content['archive_html'] ?? $content['html'] ?? '';
    }

    private function audienceId(): string
    {
        return config('services.mailchimp.audience_id');
    }

    /**
     * Mailchimp keys end with the data centre the account lives in, such as "-us21", which is
     * also the API's subdomain.
     */
    private function client(bool $throw = true): PendingRequest
    {
        $key = config('services.mailchimp.key');

        return $this->http
            ->baseUrl('https://'.Str::afterLast($key, '-').'.api.mailchimp.com/3.0')
            ->withBasicAuth('eppingatthemovies', $key)
            ->acceptJson()
            ->timeout(15)
            ->when($throw, fn (PendingRequest $request) => $request->throw());
    }
}
