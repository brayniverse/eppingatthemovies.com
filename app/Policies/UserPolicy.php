<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can see the users section.
     */
    public function viewAny(User $user): Response
    {
        return $user->hasAnyPermission(Permission::UsersView->value, Permission::UsersManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can create users.
     */
    public function create(User $user): Response
    {
        return $user->checkPermissionTo(Permission::UsersManage->value)
            ? Response::allow()
            : $this->deny($user);
    }

    /**
     * Determine whether the user can update another user and their roles.
     */
    public function update(User $user, User $model): Response
    {
        return $this->create($user);
    }

    /**
     * Determine whether the user can permanently delete another user.
     */
    public function delete(User $user, User $model): Response
    {
        if ($user->is($model)) {
            return Response::deny('You cannot delete your own account from here.');
        }

        return $this->create($user);
    }

    /**
     * Determine whether the user can send an invitation, which only makes sense before a password is set.
     */
    public function invite(User $user, User $model): Response
    {
        if ($model->password !== null) {
            return $this->create($user)->allowed()
                ? Response::deny('This user has already set a password.')
                : $this->create($user);
        }

        return $this->create($user);
    }

    /**
     * Deny with a 404 when the user cannot see the section at all, so its existence is not revealed.
     */
    private function deny(User $user): Response
    {
        return $this->viewAny($user)->allowed() ? Response::deny() : Response::denyAsNotFound();
    }
}
