<?php

namespace App\Http\Controllers\Admin;

use App\Actions\InviteUser;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class UserInvitationController extends Controller
{
    /**
     * Send, or resend, an invitation to a user who has not set a password.
     */
    public function store(User $user, InviteUser $inviteUser): RedirectResponse
    {
        $inviteUser($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Invitation sent to :email.', ['email' => $user->email])]);

        return back();
    }
}
