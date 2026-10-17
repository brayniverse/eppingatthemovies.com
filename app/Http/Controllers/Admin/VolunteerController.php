<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Volunteers\AssignVolunteerRole;
use App\Actions\Volunteers\RemoveVolunteerRole;
use App\Concerns\PresentsPublishingWorkflow;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VolunteerRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerController extends Controller
{
    use PresentsPublishingWorkflow;

    /**
     * List volunteer roles with how many people are in each and how many are waiting.
     */
    public function index(): Response
    {
        return Inertia::render('admin/volunteers/index', [
            'volunteerRoles' => VolunteerRole::ordered()
                ->withCount(['members', 'applications as pending_count' => fn ($query) => $query->where('status', ApplicationStatus::Pending)])
                ->get()
                ->map(fn (VolunteerRole $role) => [
                    'id' => $role->id,
                    'title' => $role->title,
                    'members_count' => $role->members_count,
                    'pending_count' => $role->pending_count,
                ]),
        ]);
    }

    /**
     * Show who is in a volunteer role.
     */
    public function show(VolunteerRole $volunteerRole): Response
    {
        $volunteerRole->load('permissionRole:id,name');

        return Inertia::render('admin/volunteers/show', [
            'volunteerRole' => [
                'id' => $volunteerRole->id,
                'title' => $volunteerRole->title,
                'grants_role' => $volunteerRole->permissionRole?->name,
            ],
            'members' => $volunteerRole->members()->orderBy('name')->get()->map(fn (User $member) => [
                'id' => $member->id,
                'name' => $member->name,
                'email' => $member->email,
                'phone' => $member->phone,
                'joined_at' => $this->displayTime($member->pivot->created_at, 'j M Y'),
            ]),
        ]);
    }

    /**
     * Add an existing user to the volunteer role without an application.
     */
    public function storeMember(Request $request, VolunteerRole $volunteerRole, AssignVolunteerRole $assignVolunteerRole): RedirectResponse
    {
        $validated = $request->validate(
            ['email' => ['required', 'email', Rule::exists(User::class, 'email')]],
            ['email.exists' => 'Nobody has that email address. Add them as a user first.'],
        );

        $user = User::firstWhere('email', $validated['email']);

        $assignVolunteerRole($volunteerRole, $user, $request->user(), 'email');

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':name added.', ['name' => $user->name])]);

        return back();
    }

    /**
     * Remove someone from the volunteer role.
     */
    public function destroyMember(Request $request, VolunteerRole $volunteerRole, User $user, RemoveVolunteerRole $removeVolunteerRole): RedirectResponse
    {
        $removeVolunteerRole($volunteerRole, $user, $request->user());

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':name removed.', ['name' => $user->name])]);

        return back();
    }
}
