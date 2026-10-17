<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

/**
 * Website content edited directly, without review: sponsors and volunteer roles.
 */
class ContentPolicy
{
    /**
     * Determine whether the user can manage website content; without content.manage the section is a 404.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::ContentManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function create(User $user): Response
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Model $content): Response
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Model $content): Response
    {
        return $this->viewAny($user);
    }
}
