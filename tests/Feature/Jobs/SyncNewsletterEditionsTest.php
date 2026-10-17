<?php

use App\Jobs\SyncNewsletterEditions;
use App\Models\NewsletterEdition;
use Illuminate\Support\Facades\Http;

/**
 * @return array<string, mixed>
 */
function sentCampaign(string $id, string $subject, string $sentAt, ?string $previewText = null): array
{
    return ['id' => $id, 'send_time' => $sentAt, 'settings' => ['subject_line' => $subject, 'preview_text' => $previewText]];
}

it('imports sent campaigns from the newsletter folder with their cleaned content', function () {
    fakeMailchimp([
        'GET campaigns' => ['total_items' => 1, 'campaigns' => [sentCampaign('c1', 'October at the movies', '2026-10-01T09:00:00+00:00', 'Jaws is coming')]],
        'GET campaigns/c1/content' => ['archive_html' => '<html><body><table><tr><td><p style="color:red">See you there</p><script>alert(1)</script></td></tr></table></body></html>'],
    ]);

    SyncNewsletterEditions::dispatchSync();

    expect(NewsletterEdition::sole())
        ->mailchimp_campaign_id->toBe('c1')
        ->subject->toBe('October at the movies')
        ->slug->toBe('october-at-the-movies')
        ->preview_text->toBe('Jaws is coming')
        ->sent_at->toEqual(now()->parse('2026-10-01 09:00:00'))
        ->source_html->toContain('<script>')
        ->content_html->toBe('<div><p>See you there</p></div>')
        ->is_hidden->toBeFalse();

    expect(sentToMailchimp('GET', 'campaigns')->sole()['folder_id'])->toBe('folder1');
});

it('skips campaigns already imported and keeps editions no longer in the folder', function () {
    $imported = NewsletterEdition::factory()->create(['mailchimp_campaign_id' => 'c1']);
    $removedFromFolder = NewsletterEdition::factory()->create(['mailchimp_campaign_id' => 'gone']);
    fakeMailchimp([
        'GET campaigns' => ['total_items' => 1, 'campaigns' => [sentCampaign('c1', 'Changed subject', '2026-10-01T09:00:00+00:00')]],
    ]);

    SyncNewsletterEditions::dispatchSync();

    expect(sentToMailchimp('GET', 'campaigns/c1/content'))->toBeEmpty();
    expect($imported->fresh()->subject)->toBe($imported->subject);
    $this->assertModelExists($removedFromFolder);
});

it('gives editions with the same subject their own slugs', function () {
    NewsletterEdition::factory()->create(['slug' => 'newsletter']);
    fakeMailchimp([
        'GET campaigns' => ['total_items' => 2, 'campaigns' => [
            sentCampaign('c1', 'Newsletter', '2026-09-01T09:00:00+00:00'),
            sentCampaign('c2', '🎬', '2026-10-01T09:00:00+00:00'),
        ]],
        'GET campaigns/c1/content' => ['archive_html' => '<p>September</p>'],
        'GET campaigns/c2/content' => ['archive_html' => '<p>October</p>'],
    ]);

    SyncNewsletterEditions::dispatchSync();

    expect(NewsletterEdition::where('mailchimp_campaign_id', 'c1')->value('slug'))->toBe('newsletter-2');
    expect(NewsletterEdition::where('mailchimp_campaign_id', 'c2')->value('slug'))->toBe('newsletter-2026-10-01');
});

it('follows the pagination of the campaign list', function () {
    fakeMailchimp([
        'GET campaigns' => Http::sequence()
            ->push(['total_items' => 101, 'campaigns' => array_map(fn (int $i) => sentCampaign("c{$i}", "Edition {$i}", '2026-01-01T09:00:00+00:00'), range(1, 100))])
            ->push(['total_items' => 101, 'campaigns' => [sentCampaign('c101', 'Edition 101', '2026-02-01T09:00:00+00:00')]]),
        ...collect(range(1, 101))->mapWithKeys(fn (int $i) => ["GET campaigns/c{$i}/content" => ['archive_html' => '<p>Hi</p>']])->all(),
    ]);

    SyncNewsletterEditions::dispatchSync();

    expect(NewsletterEdition::count())->toBe(101);
    expect(sentToMailchimp('GET', 'campaigns')->map(fn ($request) => $request['offset'])->all())->toBe([0, 100]);
});
