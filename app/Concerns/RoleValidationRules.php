<?php

namespace App\Concerns;

use App\Enums\Permission;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

trait RoleValidationRules
{
    use PreventsPrivilegeEscalation;

    /**
     * Get the validation rules for a role.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function roleRules(?Role $role = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique(Role::class, 'name')->ignore($role)],
            'permissions' => ['array'],
            'permissions.*' => [Rule::enum(Permission::class)],
        ];
    }

    /**
     * Ensure the acting user only grants or revokes permissions they hold.
     *
     * @return array<int, callable(Validator): void>
     */
    protected function permissionChangeChecks(?Role $role = null): array
    {
        return [
            function (Validator $validator) use ($role) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $currentPermissions = $role?->permissions->pluck('name') ?? collect();
                $requestedPermissions = collect($this->validated('permissions', []));

                $changedPermissions = $requestedPermissions->diff($currentPermissions)
                    ->merge($currentPermissions->diff($requestedPermissions));

                if ($this->permissionsNotHeldBy($this->user(), $changedPermissions)->isNotEmpty()) {
                    $validator->errors()->add('permissions', 'You cannot grant or revoke permissions you do not hold.');
                }
            },
        ];
    }
}
