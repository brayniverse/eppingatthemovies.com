<?php

namespace App\Actions\Volunteers;

use App\Actions\PreventRoleManagerLockout;
use App\Concerns\PreventsPrivilegeEscalation;
use App\Models\User;
use App\Models\VolunteerRole;
use Illuminate\Validation\ValidationException;

class RemoveVolunteerRole
{
    use PreventsPrivilegeEscalation;

    public function __construct(private PreventRoleManagerLockout $preventLockout) {}

    /**
     * Remove the user from the volunteer role, and take away its linked permission role
     * unless another of their volunteer roles still gives it.
     *
     * @throws ValidationException
     */
    public function __invoke(VolunteerRole $volunteerRole, User $user, User $actor): void
    {
        $permissionRole = $volunteerRole->permissionRole;

        if ($permissionRole && $this->permissionsNotHeldBy($actor, $permissionRole->permissions->pluck('name'))->isNotEmpty()) {
            throw ValidationException::withMessages([
                'member' => "{$volunteerRole->title} gives the {$permissionRole->name} role, which has permissions you do not hold. Ask someone who holds them.",
            ]);
        }

        ($this->preventLockout)(function () use ($volunteerRole, $user, $permissionRole) {
            $volunteerRole->members()->detach($user->id);

            $stillGrantedElsewhere = $permissionRole && $user->volunteerRoles()->where('role_id', $permissionRole->id)->exists();

            if ($permissionRole && ! $stillGrantedElsewhere) {
                $user->removeRole($permissionRole);
            }
        }, 'member');
    }
}
