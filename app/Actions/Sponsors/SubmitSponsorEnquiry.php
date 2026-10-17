<?php

namespace App\Actions\Sponsors;

use App\Enums\Permission;
use App\Models\SponsorEnquiry;
use App\Models\User;
use App\Notifications\NewSponsorEnquiry;
use App\Notifications\SponsorEnquiryReceived;
use Illuminate\Support\Facades\Notification;

class SubmitSponsorEnquiry
{
    /**
     * Record the enquiry, thank the enquirer and tell the people who handle sponsorship.
     *
     * @param  array{name: string, email: string, organisation?: string|null, phone?: string|null, message: string}  $details
     */
    public function __invoke(array $details): SponsorEnquiry
    {
        $enquiry = SponsorEnquiry::create($details);

        Notification::route('mail', [$enquiry->email => $enquiry->name])
            ->notify(new SponsorEnquiryReceived($enquiry->name));

        Notification::send(
            User::holdingPermission(Permission::SponsorEnquiriesManage)->get(),
            new NewSponsorEnquiry($enquiry),
        );

        return $enquiry;
    }
}
