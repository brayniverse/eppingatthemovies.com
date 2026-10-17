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
use Illuminate\Support\Str;

class SubmitVolunteerApplication
{
    /**
     * Record one application per chosen role, attached to the signed-in user, to the user
     * with that email, or to a new user without a password.
     *
     * Roles the person already has, or has a pending application for, are silently skipped,
     * so the form never reveals anything about someone else's email address.
     *
     * @param  array{name: string, email: string, phone?: string|null, message?: string|null, roles: list<int|string>}  $details
     * @return Collection<int, VolunteerApplication> the applications created, which may be none
     */
    public function __invoke(array $details, ?User $signedInUser): Collection
    {
        $user = $signedInUser ?? User::firstWhere('email', Str::lower($details['email']));
        $volunteerRoles = VolunteerRole::whereKey($details['roles'])
            ->when($user, fn ($query) => $query
                ->whereDoesntHave('members', fn ($query) => $query->whereKey($user->id))
                ->whereDoesntHave('applications', fn ($query) => $query->where('user_id', $user->id)->where('status', ApplicationStatus::Pending)))
            ->ordered()
            ->get();

        if ($volunteerRoles->isEmpty()) {
            return collect();
        }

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
}
