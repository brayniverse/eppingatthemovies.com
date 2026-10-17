<?php

namespace App\Policies;

use App\Models\Screening;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ScreeningPolicy extends PublishablePolicy
{
    protected function permissions(): array
    {
        return Screening::publishingPermissions();
    }

    /**
     * Determine whether the user can look up films on TMDB to fill in a screening.
     */
    public function lookUpFilms(User $user): Response
    {
        return $this->allowIfHolds($user, $this->permissions()['edit'], $this->permissions()['publish']);
    }
}
