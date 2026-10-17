<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterSignupRequest;
use App\Models\NewsletterEdition;
use App\Services\MailchimpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

class NewsletterController extends Controller
{
    /**
     * The Mailchimp tag that marks subscribers who signed up on the website.
     */
    public const string SIGNUP_TAG = 'website';

    /**
     * List past editions, newest first.
     */
    public function index(): Response
    {
        $editions = NewsletterEdition::visible()
            ->orderByDesc('sent_at')
            ->paginate(12)
            ->through(fn (NewsletterEdition $edition) => $this->summary($edition));

        return Inertia::render('newsletter/index', [
            'editions' => $editions,
        ]);
    }

    /**
     * Show a past edition.
     */
    public function show(string $slug): Response
    {
        $edition = NewsletterEdition::visible()->where('slug', $slug)->firstOrFail();

        return Inertia::render('newsletter/show', [
            'edition' => [
                ...$this->summary($edition),
                'content_html' => $edition->content_html,
                'sent_at' => $edition->sent_at->toAtomString(),
            ],
        ]);
    }

    /**
     * Sign someone up in Mailchimp, which sends the confirmation email.
     *
     * Every signup gets the same response, whether the address is new or already on the list,
     * so the form never reveals who subscribes. Spam caught by the honeypot gets it too.
     */
    public function store(NewsletterSignupRequest $request, MailchimpService $mailchimp): RedirectResponse
    {
        if (! $request->isSpam()) {
            try {
                throw_unless(MailchimpService::isConfigured(), RuntimeException::class, 'Mailchimp is not configured.');

                $mailchimp->subscribe($request->validated('email'), self::SIGNUP_TAG);
            } catch (Throwable $exception) {
                Log::error('Newsletter signup failed.', ['exception' => $exception]);

                throw ValidationException::withMessages([
                    'email' => __("We couldn't sign you up just now. Please try again later."),
                ]);
            }
        }

        return back();
    }

    /**
     * @return array{slug: string, subject: string, preview_text: string|null, date: string}
     */
    private function summary(NewsletterEdition $edition): array
    {
        return [
            'slug' => $edition->slug,
            'subject' => $edition->subject,
            'preview_text' => $edition->preview_text,
            'date' => $edition->sent_at->setTimezone(config('app.display_timezone'))->format('j F Y'),
        ];
    }
}
