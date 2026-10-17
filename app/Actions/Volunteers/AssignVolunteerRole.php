<?php

namespace App\Actions\Volunteers;

use App\Concerns\PreventsPrivilegeEscalation;
use App\Models\User;
use App\Models\VolunteerRole;
use Illuminate\Validation\ValidationException;

class AssignVolunteerRole
{
    use PreventsPrivilegeEscalation;

    /**
     * Add the user to the volunteer role, and give them its linked permission role.
     *
     * @throws ValidationException when the role grants permissions the actor does not hold
     */
    public function __invoke(VolunteerRole $volunteerRole, User $user, User $actor, string $errorKey = 'user'): void
    {
        $permissionRole = $volunteerRole->permissionRole;

        if ($permissionRole && $this->permissionsNotHeldBy($actor, $permissionRole->permissions->pluck('name'))->isNotEmpty()) {
            throw ValidationException::withMessages([
                $errorKey => "{$volunteerRole->title} gives the {$permissionRole->name} role, which has permissions you do not hold. Ask someone who holds them.",
            ]);
        }

        $volunteerRole->members()->syncWithoutDetaching([$user->id]);

        if ($permissionRole) {
            $user->assignRole($permissionRole);
        }
    }
}
