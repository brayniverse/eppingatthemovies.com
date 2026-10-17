<?php

namespace App\Concerns;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

trait UserValidationRules
{
    use PreventsPrivilegeEscalation, ProfileValidationRules;

    /**
     * Get the validation rules for a user managed from the admin area.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function userRules(?int $userId = null): array
    {
        return [
            ...$this->profileRules($userId),
            'phone' => ['nullable', 'string', 'max:50'],
            'send_invite' => ['boolean'],
            'roles' => ['array'],
            'roles.*' => ['integer', Rule::exists(Role::class, 'id')],
        ];
    }

    /**
     * Ensure the acting user only assigns or removes roles whose permissions they hold.
     *
     * @return array<int, callable(Validator): void>
     */
    protected function roleAssignmentChecks(?User $user = null): array
    {
        return [
            function (Validator $validator) use ($user) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $currentRoleIds = $user?->roles()->pluck('id') ?? collect();
                $requestedRoleIds = collect($this->validated('roles', []))->map(fn ($id) => (int) $id);

                $changedRoles = Role::with('permissions')
                    ->whereIn('id', $requestedRoleIds->diff($currentRoleIds)->merge($currentRoleIds->diff($requestedRoleIds)))
                    ->get();

                foreach ($changedRoles as $role) {
                    if ($this->permissionsNotHeldBy($this->user(), $role->permissions->pluck('name'))->isNotEmpty()) {
                        $validator->errors()->add('roles', "You cannot assign or remove the {$role->name} role because it has permissions you do not hold.");
                    }
                }
            },
        ];
    }
}
