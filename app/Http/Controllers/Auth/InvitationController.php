<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AcceptInvitationRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class InvitationController extends Controller
{
    /**
     * Show the form for choosing a password from an invitation link.
     */
    public function show(User $user): Response|RedirectResponse
    {
        if ($user->password !== null) {
            return $this->alreadyAccepted();
        }

        return Inertia::render('auth/accept-invitation', [
            'name' => $user->name,
            'email' => $user->email,
            'action' => request()->fullUrl(),
        ]);
    }

    /**
     * Set the password, verify the email address and sign the user in.
     */
    public function store(AcceptInvitationRequest $request, User $user): RedirectResponse
    {
        if ($user->password !== null) {
            return $this->alreadyAccepted();
        }

        $user->forceFill([
            'password' => $request->validated('password'),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Send people who have already set a password to the sign-in page, since the link is single-use.
     */
    private function alreadyAccepted(): RedirectResponse
    {
        return to_route('login')->with('status', __('Your account is already set up. Sign in, or reset your password if you have forgotten it.'));
    }
}
