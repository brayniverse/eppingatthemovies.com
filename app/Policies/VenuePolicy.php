<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Auth\Access\Response;

class VenuePolicy
{
    /**
     * Determine whether the user can see the venues section.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::VenuesManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can create venues.
     */
    public function create(User $user): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can edit a venue.
     */
    public function update(User $user, Venue $venue): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can archive a venue.
     */
    public function delete(User $user, Venue $venue): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can restore an archived venue.
     */
    public function restore(User $user, Venue $venue): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can permanently delete a venue that no screening has used.
     */
    public function forceDelete(User $user, Venue $venue): Response
    {
        if ($this->viewAny($user)->denied()) {
            return Response::denyAsNotFound();
        }

        return $venue->hasBeenUsed()
            ? Response::deny('This venue has been used by a screening, so it can only be archived.')
            : Response::allow();
    }
}
