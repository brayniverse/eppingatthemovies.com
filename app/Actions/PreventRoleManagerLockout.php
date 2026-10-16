<?php

namespace App\Actions;

use App\Enums\Permission;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

class PreventRoleManagerLockout
{
    public function __construct(private PermissionRegistrar $registrar) {}

    /**
     * Run the change, rolling it back if it would leave nobody able to manage roles.
     *
     * @template TResult
     *
     * @param  Closure(): TResult  $change
     * @return TResult
     *
     * @throws ValidationException
     */
    public function __invoke(Closure $change, string $errorKey): mixed
    {
        return DB::transaction(function () use ($change, $errorKey) {
            $hadRoleManager = User::holdingPermission(Permission::RolesManage)->exists();

            $result = $change();

            $this->registrar->forgetCachedPermissions();

            if ($hadRoleManager && ! User::holdingPermission(Permission::RolesManage)->exists()) {
                throw ValidationException::withMessages([
                    $errorKey => 'This change would leave nobody able to manage roles.',
                ]);
            }

            return $result;
        });
    }
}
