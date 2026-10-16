<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Enums\ScreeningStatus;
use App\Enums\ScreeningTransition;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ScreeningPolicy
{
    /**
     * Determine whether the user can see the programme, including drafts.
     */
    public function viewAny(User $user): Response
    {
        return $user->hasAnyPermission(
            Permission::ProgrammeView->value,
            Permission::ProgrammeEdit->value,
            Permission::ProgrammePublish->value,
        ) ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can see a screening in the programme.
     */
    public function view(User $user, Screening $screening): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create draft screenings.
     */
    public function create(User $user): Response
    {
        return $this->allowIfHolds($user, Permission::ProgrammeEdit);
    }

    /**
     * Determine whether the user can look up films on TMDB to fill in a screening.
     */
    public function lookUpFilms(User $user): Response
    {
        return $this->allowIfHolds($user, Permission::ProgrammeEdit, Permission::ProgrammePublish);
    }

    /**
     * Determine whether the user can edit a screening.
     *
     * Drafts can be edited by editors; once submitted, only publishers can edit, so a
     * reviewer approves exactly what was submitted.
     */
    public function update(User $user, Screening $screening): Response
    {
        return $screening->status === ScreeningStatus::Draft
            ? $this->allowIfHolds($user, Permission::ProgrammeEdit, Permission::ProgrammePublish)
            : $this->allowIfHolds($user, Permission::ProgrammePublish);
    }

    /**
     * Determine whether the user can delete a screening; only drafts can be deleted.
     */
    public function delete(User $user, Screening $screening): Response
    {
        $response = $this->allowIfHolds($user, Permission::ProgrammeEdit);

        if ($response->allowed() && $screening->status !== ScreeningStatus::Draft) {
            return Response::deny('Only draft screenings can be deleted. Unpublish or cancel it instead.');
        }

        return $response;
    }

    /**
     * Determine whether the user can move the screening to another status.
     */
    public function transition(User $user, Screening $screening, ScreeningTransition $transition): Response
    {
        $response = $this->allowIfHolds($user, ...$transition->permissions());

        if ($response->allowed() && ! $transition->canApplyTo($screening->status)) {
            return Response::deny("{$transition->label()} is not available while the screening is ".strtolower($screening->status->label()).'.');
        }

        return $response;
    }

    /**
     * Allow when the user holds any of the permissions; otherwise deny with a 403, or a
     * 404 when they cannot see the programme at all.
     */
    private function allowIfHolds(User $user, Permission ...$permissions): Response
    {
        if ($this->viewAny($user)->denied()) {
            return Response::denyAsNotFound();
        }

        return $user->hasAnyPermission(...array_column($permissions, 'value'))
            ? Response::allow()
            : Response::deny();
    }
}
