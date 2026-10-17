<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared rules for content that uses the publishing workflow.
 *
 * Anyone with one of the type's permissions can see it; with none they get a 404.
 * Drafts can be edited by editors, but once submitted only publishers can edit,
 * so a reviewer approves exactly what was submitted.
 */
abstract class PublishablePolicy
{
    /**
     * Get the permissions for the type this policy covers.
     *
     * @return array{view: Permission, edit: Permission, publish: Permission}
     */
    abstract protected function permissions(): array;

    /**
     * Determine whether the user can see the section, including drafts.
     */
    public function viewAny(User $user): Response
    {
        return $user->hasAnyPermission(...array_column($this->permissions(), 'value'))
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can see an item.
     */
    public function view(User $user, Model $publishable): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create drafts.
     */
    public function create(User $user): Response
    {
        return $this->allowIfHolds($user, $this->permissions()['edit']);
    }

    /**
     * Determine whether the user can edit an item.
     */
    public function update(User $user, Model $publishable): Response
    {
        return $publishable->status === PublishingStatus::Draft
            ? $this->allowIfHolds($user, $this->permissions()['edit'], $this->permissions()['publish'])
            : $this->allowIfHolds($user, $this->permissions()['publish']);
    }

    /**
     * Determine whether the user can delete an item; only drafts can be deleted.
     */
    public function delete(User $user, Model $publishable): Response
    {
        $response = $this->allowIfHolds($user, $this->permissions()['edit']);

        if ($response->allowed() && $publishable->status !== PublishingStatus::Draft) {
            return Response::deny('Only drafts can be deleted. Unpublish it instead.');
        }

        return $response;
    }

    /**
     * Determine whether the user can move the item to another status.
     */
    public function transition(User $user, Model $publishable, PublishingTransition $transition): Response
    {
        $response = $this->allowIfHolds($user, ...$transition->permissions($this->permissions()));

        if ($response->allowed() && (! in_array($transition, $publishable::publishingTransitions(), true) || ! $transition->canApplyTo($publishable->status))) {
            return Response::deny("{$transition->label()} is not available while this is ".strtolower($publishable->status->label()).'.');
        }

        return $response;
    }

    /**
     * Allow when the user holds any of the permissions; otherwise deny with a 403, or a
     * 404 when they cannot see the section at all.
     */
    protected function allowIfHolds(User $user, Permission ...$permissions): Response
    {
        if ($this->viewAny($user)->denied()) {
            return Response::denyAsNotFound();
        }

        return $user->hasAnyPermission(...array_column($permissions, 'value'))
            ? Response::allow()
            : Response::deny();
    }
}
