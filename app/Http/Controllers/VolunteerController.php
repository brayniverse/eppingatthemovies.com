<?php

namespace App\Http\Controllers;

use App\Actions\Volunteers\SubmitVolunteerApplication;
use App\Http\Requests\VolunteerApplicationRequest;
use App\Models\VolunteerRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VolunteerController extends Controller
{
    /**
     * Show the roles taking applications and the form for applying.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('volunteer/apply', [
            'roles' => VolunteerRole::acceptingApplications()->ordered()->get()->map(fn (VolunteerRole $role) => [
                'id' => $role->id,
                'title' => $role->title,
                'need' => $role->need,
                'commitment' => $role->commitment,
                'blurb' => $role->blurb,
                'urgent' => $role->is_urgent,
            ]),
            'selectedRole' => $request->integer('role') ?: null,
            'applicant' => $request->user()?->only(['name', 'email', 'phone']),
            'submitted' => $request->session()->get('volunteer_application_submitted', false),
        ]);
    }

    /**
     * Record the application. Spam caught by the honeypot gets the same response, so bots learn nothing.
     */
    public function store(VolunteerApplicationRequest $request, SubmitVolunteerApplication $submitVolunteerApplication): RedirectResponse
    {
        if (! $request->isSpam()) {
            $submitVolunteerApplication([
                ...$request->validated(),
                'email' => $request->user()?->email ?? $request->validated('email'),
            ], $request->user());
        }

        return to_route('volunteer.create')->with('volunteer_application_submitted', true);
    }
}
