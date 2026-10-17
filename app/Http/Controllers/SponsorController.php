<?php

namespace App\Http\Controllers;

use App\Actions\Sponsors\SubmitSponsorEnquiry;
use App\Http\Requests\SponsorEnquiryRequest;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SponsorController extends Controller
{
    /**
     * Show why and how to support the cinema, with the form for getting in touch.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('sponsor', [
            'sponsors' => Sponsor::where('is_visible', true)->ordered()->get()->map(fn (Sponsor $sponsor) => [
                'name' => $sponsor->name,
                'role' => $sponsor->category,
                'logoUrl' => $sponsor->logoUrl(),
                'websiteUrl' => $sponsor->website_url,
            ]),
            'submitted' => $request->session()->get('sponsor_enquiry_submitted', false),
        ]);
    }

    /**
     * Record the enquiry. Spam caught by the honeypot gets the same response, so bots learn nothing.
     */
    public function store(SponsorEnquiryRequest $request, SubmitSponsorEnquiry $submitSponsorEnquiry): RedirectResponse
    {
        if (! $request->isSpam()) {
            $submitSponsorEnquiry($request->validated());
        }

        return to_route('sponsor.create')->with('sponsor_enquiry_submitted', true);
    }
}
