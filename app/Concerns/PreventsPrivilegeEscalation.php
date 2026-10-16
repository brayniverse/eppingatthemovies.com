<?php

namespace App\Concerns;

use App\Models\User;
use Illuminate\Support\Collection;

trait PreventsPrivilegeEscalation
{
    /**
     * Get the permissions in the given list that the acting user does not hold themselves.
     *
     * @param  iterable<string>  $permissionNames
     * @return Collection<int, string>
     */
    protected function permissionsNotHeldBy(User $actor, iterable $permissionNames): Collection
    {
        return collect($permissionNames)
            ->diff($actor->getAllPermissions()->pluck('name'))
            ->values();
    }
}
