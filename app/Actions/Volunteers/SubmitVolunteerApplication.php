<?php

namespace App\Actions\Volunteers;

use App\Enums\ApplicationStatus;
use App\Enums\Permission;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use App\Notifications\NewVolunteerApplications;
use App\Notifications\VolunteerApplicationReceived;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class SubmitVolunteerApplication
{
    /**
     * Record one application per chosen role, attached to the signed-in user, to the user
     * with that email, or to a new user without a password.
     *
     * @param  array{name: string, email: string, phone?: string|null, message?: string|null, roles: list<int|string>}  $details
     * @return Collection<int, VolunteerApplication>
     *
     * @throws ValidationException when the person has already applied for, or already has, one of the roles
     */
    public function __invoke(array $details, ?User $signedInUser): Collection
    {
        $user = $signedInUser ?? User::firstWhere('email', $details['email']);
        $volunteerRoles = VolunteerRole::whereKey($details['roles'])->ordered()->get();

        $this->ensureNotAlreadyApplied($volunteerRoles, $user);

        $applications = DB::transaction(function () use ($details, $user, $volunteerRoles) {
            $user ??= User::create([
                'name' => $details['name'],
                'email' => $details['email'],
                'phone' => $details['phone'] ?? null,
            ]);

            return $volunteerRoles->map(fn (VolunteerRole $volunteerRole) => VolunteerApplication::create([
                'volunteer_role_id' => $volunteerRole->id,
                'user_id' => $user->id,
                'name' => $details['name'],
                'phone' => $details['phone'] ?? null,
                'message' => $details['message'] ?? null,
            ]));
        });

        $applicant = $applications->first()->user;

        $applicant->notify(new VolunteerApplicationReceived($volunteerRoles->pluck('title')->all()));

        Notification::send(
            User::holdingPermission(Permission::VolunteersManage)->whereKeyNot($applicant->id)->get(),
            new NewVolunteerApplications($applications),
        );

        return $applications;
    }

    /**
     * @param  Collection<int, VolunteerRole>  $volunteerRoles
     */
    private function ensureNotAlreadyApplied(Collection $volunteerRoles, ?User $user): void
    {
        if ($user === null) {
            return;
        }

        $messages = $volunteerRoles->map(function (VolunteerRole $volunteerRole) use ($user) {
            if ($volunteerRole->members()->whereKey($user->id)->exists()) {
                return "This email address is already a {$volunteerRole->title} volunteer.";
            }

            if ($volunteerRole->applications()->where('user_id', $user->id)->where('status', ApplicationStatus::Pending)->exists()) {
                return "There's already an application for {$volunteerRole->title} with this email address.";
            }

            return null;
        })->filter()->values();

        if ($messages->isNotEmpty()) {
            throw ValidationException::withMessages(['roles' => $messages->all()]);
        }
    }
}
