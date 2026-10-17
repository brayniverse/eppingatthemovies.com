<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Auth\Access\Response;

class VolunteerApplicationPolicy
{
    /**
     * Determine whether the user can review applications; without volunteers.manage the section is a 404.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::VolunteersManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function view(User $user, VolunteerApplication $application): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can approve or decline an application.
     */
    public function decide(User $user, VolunteerApplication $application): Response
    {
        return $this->viewAny($user);
    }
}
