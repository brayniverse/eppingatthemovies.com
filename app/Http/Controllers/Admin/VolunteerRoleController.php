<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VolunteerRoleIcon;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VolunteerRoleRequest;
use App\Models\VolunteerRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class VolunteerRoleController extends Controller
{
    /**
     * List volunteer roles in the order they appear on the homepage.
     */
    public function index(): Response
    {
        return Inertia::render('admin/volunteer-roles/index', [
            'volunteerRoles' => VolunteerRole::ordered()->with('permissionRole:id,name')->get()->map(fn (VolunteerRole $role) => [
                'id' => $role->id,
                'title' => $role->title,
                'need' => $role->need,
                'is_urgent' => $role->is_urgent,
                'is_visible' => $role->is_visible,
                'is_accepting_applications' => $role->is_accepting_applications,
                'permission_role' => $role->permissionRole?->name,
            ]),
        ]);
    }

    /**
     * Show the form for adding a volunteer role.
     */
    public function create(): Response
    {
        return Inertia::render('admin/volunteer-roles/create', $this->formOptions());
    }

    /**
     * Add a volunteer role to the end of the list.
     */
    public function store(VolunteerRoleRequest $request): RedirectResponse
    {
        VolunteerRole::create($request->volunteerRoleAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Volunteer role added.')]);

        return to_route('admin.volunteer-roles.index');
    }

    /**
     * Show the form for editing a volunteer role.
     */
    public function edit(Request $request, VolunteerRole $volunteerRole): Response
    {
        return Inertia::render('admin/volunteer-roles/edit', [
            ...$this->formOptions(),
            'canDelete' => $request->user()->can('delete', $volunteerRole),
            'volunteerRole' => [
                ...$volunteerRole->only(['id', 'title', 'need', 'is_urgent', 'commitment', 'blurb', 'role_id', 'is_visible', 'is_accepting_applications']),
                'icon' => $volunteerRole->icon->value,
                'skills' => implode("\n", $volunteerRole->skills ?? []),
            ],
        ]);
    }

    /**
     * Update a volunteer role.
     */
    public function update(VolunteerRoleRequest $request, VolunteerRole $volunteerRole): RedirectResponse
    {
        $volunteerRole->update($request->volunteerRoleAttributes());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Volunteer role updated.')]);

        return to_route('admin.volunteer-roles.index');
    }

    /**
     * Move a volunteer role up or down the list.
     */
    public function move(Request $request, VolunteerRole $volunteerRole): RedirectResponse
    {
        $volunteerRole->move($request->validate(['direction' => ['required', 'in:up,down']])['direction'] === 'up' ? -1 : 1);

        return back();
    }

    /**
     * Delete a volunteer role.
     */
    public function destroy(VolunteerRole $volunteerRole): RedirectResponse
    {
        $volunteerRole->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Volunteer role deleted.')]);

        return to_route('admin.volunteer-roles.index');
    }

    /**
     * @return array{icons: list<array{value: string, label: string}>, permissionRoles: list<array{id: int, name: string}>}
     */
    private function formOptions(): array
    {
        return [
            'icons' => collect(VolunteerRoleIcon::cases())->map(fn (VolunteerRoleIcon $icon) => ['value' => $icon->value, 'label' => $icon->label()])->all(),
            'permissionRoles' => Role::orderBy('name')->get(['id', 'name'])->map(fn (Role $role) => ['id' => $role->id, 'name' => $role->name])->all(),
        ];
    }
}
