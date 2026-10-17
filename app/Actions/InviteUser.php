<?php

namespace App\Actions;

use App\Models\User;
use App\Notifications\UserInvited;

class InviteUser
{
    /**
     * Email the user a link for choosing their password, and record when it was sent.
     */
    public function __invoke(User $user): void
    {
        $user->forceFill(['invited_at' => now()])->save();

        $user->notify(new UserInvited);
    }
}
