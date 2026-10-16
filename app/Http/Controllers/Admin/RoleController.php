<?php

namespace App\Http\Controllers\Admin;

use App\Actions\PreventRoleManagerLockout;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * List roles with their user and permission counts.
     */
    public function index(Request $request): Response
    {
        $roles = Role::query()
            ->withCount(['users', 'permissions'])
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'users_count' => $role->users_count,
                'permissions_count' => $role->permissions_count,
                'can_update' => $request->user()->can('update', $role),
            ]);

        return Inertia::render('admin/roles/index', [
            'roles' => $roles,
        ]);
    }

    /**
     * Show the form for creating a role.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('admin/roles/create', [
            'permissions' => $this->permissionOptions($request->user()),
        ]);
    }

    /**
     * Create a role with the chosen permissions.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        Role::create(['name' => $request->validated('name'), 'guard_name' => 'web'])
            ->syncPermissions($request->validated('permissions', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role created.')]);

        return to_route('admin.roles.index');
    }

    /**
     * Show the form for editing a role.
     */
    public function edit(Request $request, Role $role): Response
    {
        return Inertia::render('admin/roles/edit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
                'users_count' => $role->users()->count(),
            ],
            'permissions' => $this->permissionOptions($request->user()),
        ]);
    }

    /**
     * Rename a role and update its permissions.
     */
    public function update(UpdateRoleRequest $request, Role $role, PreventRoleManagerLockout $preventLockout): RedirectResponse
    {
        $preventLockout(function () use ($request, $role) {
            $role->update(['name' => $request->validated('name')]);
            $role->syncPermissions($request->validated('permissions', []));
        }, 'permissions');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role updated.')]);

        return to_route('admin.roles.index');
    }

    /**
     * Delete a role, removing it from every user who has it.
     */
    public function destroy(Role $role, PreventRoleManagerLockout $preventLockout): RedirectResponse
    {
        $preventLockout(fn () => $role->delete(), 'delete');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Role deleted.')]);

        return to_route('admin.roles.index');
    }

    /**
     * Get every permission, flagging those the actor may grant or revoke.
     *
     * @return list<array{value: string, label: string, grantable: bool}>
     */
    private function permissionOptions(User $actor): array
    {
        $heldPermissions = $actor->getAllPermissions()->pluck('name');

        return collect(Permission::cases())
            ->map(fn (Permission $permission) => [
                'value' => $permission->value,
                'label' => $permission->label(),
                'grantable' => $heldPermissions->contains($permission->value),
            ])
            ->all();
    }
}
