<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncNewsletterEditions;
use App\Services\MailchimpService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class NewsletterSyncController extends Controller
{
    /**
     * Queue an import of newly sent editions, for when they should be online before the daily sync.
     */
    public function store(): RedirectResponse
    {
        if (! MailchimpService::canSyncEditions()) {
            Inertia::flash('toast', ['type' => 'error', 'message' => __('Mailchimp is not set up yet.')]);

            return to_route('admin.newsletter.index');
        }

        SyncNewsletterEditions::dispatch();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Checking Mailchimp for new editions. They will appear here in a minute or two.')]);

        return to_route('admin.newsletter.index');
    }
}
