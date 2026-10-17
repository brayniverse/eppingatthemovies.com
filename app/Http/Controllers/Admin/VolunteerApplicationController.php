<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Volunteers\DecideVolunteerApplication;
use App\Concerns\PresentsPublishingWorkflow;
use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerApplicationController extends Controller
{
    use PresentsPublishingWorkflow;

    /**
     * List applications, pending by default, oldest first so none are left waiting.
     */
    public function index(Request $request): Response
    {
        $status = $request->validate(['status' => ['nullable', Rule::enum(ApplicationStatus::class)]])['status'] ?? ApplicationStatus::Pending->value;

        $applications = VolunteerApplication::query()
            ->with(['volunteerRole:id,title', 'user:id,email'])
            ->where('status', $status)
            ->when($status === ApplicationStatus::Pending->value, fn ($query) => $query->oldest(), fn ($query) => $query->latest('decided_at'))
            ->paginate(25)
            ->withQueryString()
            ->through(fn (VolunteerApplication $application) => [
                'id' => $application->id,
                'name' => $application->name,
                'email' => $application->user->email,
                'role' => $application->volunteerRole->title,
                'created_at' => $this->displayTime($application->created_at, 'j M Y'),
            ]);

        return Inertia::render('admin/applications/index', [
            'applications' => $applications,
            'status' => $status,
            'statuses' => collect(ApplicationStatus::cases())->map(fn (ApplicationStatus $status) => ['value' => $status->value, 'label' => $status->label()]),
        ]);
    }

    /**
     * Show an application with the applicant's details.
     */
    public function show(VolunteerApplication $application): Response
    {
        $application->load(['volunteerRole.permissionRole:id,name', 'user', 'decider:id,name']);

        return Inertia::render('admin/applications/show', [
            'application' => [
                'id' => $application->id,
                'status' => $application->status,
                'status_label' => $application->status->label(),
                'name' => $application->name,
                'email' => $application->user->email,
                'phone' => $application->phone,
                'message' => $application->message,
                'role' => $application->volunteerRole->title,
                'grants_role' => $application->volunteerRole->permissionRole?->name,
                'has_account' => $application->user->password !== null,
                'created_at' => $this->displayTime($application->created_at),
                'decision_message' => $application->decision_message,
                'decided_by' => $application->decided_at ? ($application->decider?->name ?? 'Deleted user') : null,
                'decided_at' => $this->displayTime($application->decided_at),
            ],
        ]);
    }

    /**
     * Approve the application.
     */
    public function approve(Request $request, VolunteerApplication $application, DecideVolunteerApplication $decide): RedirectResponse
    {
        $decide->approve($application, $request->user(), $request->validate(['message' => ['nullable', 'string', 'max:2000']])['message'] ?? null);

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':name is now a :role volunteer.', ['name' => $application->name, 'role' => $application->volunteerRole->title])]);

        return to_route('admin.applications.index');
    }

    /**
     * Decline the application.
     */
    public function decline(Request $request, VolunteerApplication $application, DecideVolunteerApplication $decide): RedirectResponse
    {
        $decide->decline($application, $request->user(), $request->validate(['message' => ['nullable', 'string', 'max:2000']])['message'] ?? null);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Application declined.')]);

        return to_route('admin.applications.index');
    }
}
