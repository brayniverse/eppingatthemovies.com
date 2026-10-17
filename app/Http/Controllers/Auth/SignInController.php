<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\SendSignInLink;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\SignInLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class SignInController extends Controller
{
    /**
     * Take the email address from the first step of signing in, asking for a password only
     * if the account has one and otherwise emailing a sign-in link.
     */
    public function store(Request $request, SendSignInLink $sendSignInLink): RedirectResponse
    {
        $email = Str::lower($request->validate(['email' => ['required', 'string', 'email', 'max:255']])['email']);

        $request->session()->put('sign_in.email', $email);

        if (User::firstWhere('email', $email)?->hasPassword()) {
            return to_route('login.password');
        }

        $sendSignInLink($email);

        return to_route('login.check-email');
    }

    /**
     * Show the second step of signing in, asking for the account's password.
     */
    public function password(Request $request): Response|RedirectResponse
    {
        $email = $request->session()->get('sign_in.email');

        if ($email === null) {
            return to_route('login');
        }

        return Inertia::render('auth/login-password', [
            'email' => $email,
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
        ]);
    }

    /**
     * Tell the person to look for the sign-in email.
     */
    public function checkEmail(Request $request): Response|RedirectResponse
    {
        $email = $request->session()->get('sign_in.email');

        if ($email === null) {
            return to_route('login');
        }

        return Inertia::render('auth/check-email', [
            'email' => $email,
            'expiresInMinutes' => SignInLink::expiresInMinutes(),
        ]);
    }
}
