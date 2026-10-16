<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    /**
     * Determine whether the user can see the roles section.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::RolesManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can create roles.
     */
    public function create(User $user): Response
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can edit a role.
     *
     * The admin role's permissions are kept in sync by `permissions:sync`, so it is read-only.
     */
    public function update(User $user, Role $role): Response
    {
        if ($this->viewAny($user)->denied()) {
            return Response::denyAsNotFound();
        }

        return $role->name === 'admin'
            ? Response::deny('The admin role is managed automatically and cannot be changed.')
            : Response::allow();
    }

    /**
     * Determine whether the user can delete a role.
     */
    public function delete(User $user, Role $role): Response
    {
        return $this->update($user, $role);
    }
}
