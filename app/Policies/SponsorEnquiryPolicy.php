<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\SponsorEnquiry;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SponsorEnquiryPolicy
{
    /**
     * Determine whether the user can handle sponsorship enquiries; without sponsor-enquiries.manage the section is a 404.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::SponsorEnquiriesManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function view(User $user, SponsorEnquiry $enquiry): Response
    {
        return $this->viewAny($user);
    }

    public function update(User $user, SponsorEnquiry $enquiry): Response
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, SponsorEnquiry $enquiry): Response
    {
        return $this->viewAny($user);
    }
}
