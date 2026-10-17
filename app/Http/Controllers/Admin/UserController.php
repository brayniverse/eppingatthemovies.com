<?php

namespace App\Http\Controllers\Admin;

use App\Actions\InviteUser;
use App\Actions\PreventRoleManagerLockout;
use App\Concerns\PreventsPrivilegeEscalation;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use PreventsPrivilegeEscalation;

    /**
     * List users, optionally filtered by name or email.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->value();
        $actor = $request->user();

        $users = User::query()
            ->with('roles:id,name')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->whereLike('name', "%{$search}%")
                ->orWhereLike('email', "%{$search}%")))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $user->roles->pluck('name'),
                'has_password' => $user->password !== null,
                'invited_at' => $user->invited_at?->diffForHumans(),
                'email_verified' => $user->email_verified_at !== null,
                'can_update' => $actor->can('update', $user),
            ]);

        return Inertia::render('admin/users/index', [
            'users' => $users,
            'filters' => ['search' => $search],
            'canCreate' => $actor->can('create', User::class),
        ]);
    }

    /**
     * Show the form for creating a user.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('admin/users/create', [
            'roles' => $this->roleOptions($request->user()),
        ]);
    }

    /**
     * Create a user without a password; they claim the account by resetting it.
     */
    public function store(StoreUserRequest $request, InviteUser $inviteUser): RedirectResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'phone']));

        $user->roles()->sync($request->validated('roles', []));

        if ($request->boolean('send_invite')) {
            $inviteUser($user);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $request->boolean('send_invite') ? __('User created and invited.') : __('User created.')]);

        return to_route('admin.users.index');
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(Request $request, User $user): Response
    {
        return Inertia::render('admin/users/edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'roles' => $user->roles()->pluck('id'),
                'invited_at' => $user->invited_at?->diffForHumans(),
            ],
            'roles' => $this->roleOptions($request->user()),
            'canDelete' => $request->user()->can('delete', $user),
            'canInvite' => $request->user()->can('invite', $user),
        ]);
    }

    /**
     * Update a user's details and roles.
     */
    public function update(UpdateUserRequest $request, User $user, PreventRoleManagerLockout $preventLockout): RedirectResponse
    {
        $user->fill($request->safe()->only(['name', 'email', 'phone']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $preventLockout(function () use ($request, $user) {
            $user->save();
            $user->roles()->sync($request->validated('roles', []));
        }, 'roles');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User updated.')]);

        return to_route('admin.users.index');
    }

    /**
     * Permanently delete a user.
     */
    public function destroy(User $user, PreventRoleManagerLockout $preventLockout): RedirectResponse
    {
        $preventLockout(fn () => $user->delete(), 'delete');

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User deleted.')]);

        return to_route('admin.users.index');
    }

    /**
     * Get the roles that can be shown in the user form, flagging those the actor may assign.
     *
     * @return list<array{id: int, name: string, assignable: bool}>
     */
    private function roleOptions(User $actor): array
    {
        return Role::with('permissions:id,name')
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'assignable' => $this->permissionsNotHeldBy($actor, $role->permissions->pluck('name'))->isEmpty(),
            ])
            ->all();
    }
}
