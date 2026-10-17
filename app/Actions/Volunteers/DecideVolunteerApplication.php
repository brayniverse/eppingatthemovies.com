<?php

namespace App\Actions\Volunteers;

use App\Actions\InviteUser;
use App\Enums\ApplicationStatus;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Notifications\VolunteerApplicationApproved;
use App\Notifications\VolunteerApplicationDeclined;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DecideVolunteerApplication
{
    public function __construct(
        private AssignVolunteerRole $assignVolunteerRole,
        private InviteUser $inviteUser,
    ) {}

    /**
     * Approve an application: add the applicant to the role, and invite them if they
     * have no password yet.
     *
     * @throws ValidationException
     */
    public function approve(VolunteerApplication $application, User $actor, ?string $message = null): void
    {
        $this->ensurePending($application);

        $applicant = $application->user;

        DB::transaction(function () use ($application, $actor, $applicant, $message) {
            ($this->assignVolunteerRole)($application->volunteerRole, $applicant, $actor, 'decision');
            $this->record($application, ApplicationStatus::Approved, $actor, $message);
        });

        $applicant->notify(new VolunteerApplicationApproved($application));

        if ($applicant->password === null) {
            ($this->inviteUser)($applicant);
        }
    }

    /**
     * Decline an application, optionally telling the applicant why.
     *
     * @throws ValidationException
     */
    public function decline(VolunteerApplication $application, User $actor, ?string $message = null): void
    {
        $this->ensurePending($application);

        $this->record($application, ApplicationStatus::Declined, $actor, $message);

        $application->user->notify(new VolunteerApplicationDeclined($application));
    }

    private function ensurePending(VolunteerApplication $application): void
    {
        if ($application->status !== ApplicationStatus::Pending) {
            throw ValidationException::withMessages(['decision' => 'This application has already been '.strtolower($application->status->label()).'.']);
        }
    }

    private function record(VolunteerApplication $application, ApplicationStatus $status, User $actor, ?string $message): void
    {
        $application->forceFill([
            'status' => $status,
            'decision_message' => filled($message) ? $message : null,
            'decided_by' => $actor->id,
            'decided_at' => now(),
        ])->save();
    }
}
