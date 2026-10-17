<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\PresentsPublishingWorkflow;
use App\Http\Controllers\Controller;
use App\Models\NewsletterEdition;
use App\Services\MailchimpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsletterEditionController extends Controller
{
    use PresentsPublishingWorkflow;

    /**
     * List every imported edition, newest first, hidden ones included.
     */
    public function index(): Response
    {
        $editions = NewsletterEdition::query()
            ->orderByDesc('sent_at')
            ->paginate(25)
            ->through(fn (NewsletterEdition $edition) => [
                'id' => $edition->id,
                'subject' => $edition->subject,
                'slug' => $edition->slug,
                'is_hidden' => $edition->is_hidden,
                'sent_at' => $this->displayTime($edition->sent_at, 'j M Y'),
            ]);

        return Inertia::render('admin/newsletter/index', [
            'editions' => $editions,
            'canSync' => MailchimpService::canSyncEditions(),
        ]);
    }

    /**
     * Show or hide an edition in the public archive.
     */
    public function update(Request $request, NewsletterEdition $edition): RedirectResponse
    {
        $validated = $request->validate(['is_hidden' => ['required', 'boolean']]);

        $edition->update($validated);

        Inertia::flash('toast', ['type' => 'success', 'message' => $edition->is_hidden ? __('Edition hidden from the archive.') : __('Edition shown in the archive.')]);

        return to_route('admin.newsletter.index');
    }
}
