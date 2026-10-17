<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy extends PublishablePolicy
{
    protected function permissions(): array
    {
        return Post::publishingPermissions();
    }

    /**
     * Determine whether the user can preview rendered Markdown while writing.
     */
    public function preview(User $user): Response
    {
        return $this->allowIfHolds($user, $this->permissions()['edit'], $this->permissions()['publish']);
    }
}
