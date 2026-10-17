<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\NewsletterEdition;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NewsletterEditionPolicy
{
    /**
     * Determine whether the user can manage the newsletter archive; without newsletter.manage the section is a 404.
     */
    public function viewAny(User $user): Response
    {
        return $user->checkPermissionTo(Permission::NewsletterManage->value)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, NewsletterEdition $edition): Response
    {
        return $this->viewAny($user);
    }

    public function sync(User $user): Response
    {
        return $this->viewAny($user);
    }
}
