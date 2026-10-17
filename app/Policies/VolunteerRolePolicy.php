<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerRole;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class VolunteerRolePolicy extends ContentPolicy
{
    /**
     * Determine whether the user can delete a volunteer role; roles with members or
     * applications must be hidden instead, so that history is kept.
     *
     * @param  VolunteerRole  $content
     */
    public function delete(User $user, Model $content): Response
    {
        $response = parent::delete($user, $content);

        if ($response->allowed() && ($content->members()->exists() || $content->applications()->exists())) {
            return Response::deny('This role has volunteers or applications. Untick “Show on the website” instead.');
        }

        return $response;
    }

    /**
     * Determine whether the user can see and change who is in a volunteer role.
     */
    public function manageMembers(User $user, ?VolunteerRole $volunteerRole = null): Response
    {
        return $user->checkPermissionTo(Permission::VolunteersManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
