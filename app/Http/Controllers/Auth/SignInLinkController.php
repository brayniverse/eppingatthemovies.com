<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\SendSignInLink;
use App\Http\Controllers\Controller;
use App\Models\SignInSuppression;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignInLinkController extends Controller
{
    /**
     * Email a sign-in link instead of asking for a password.
     */
    public function store(Request $request, SendSignInLink $sendSignInLink): RedirectResponse
    {
        $email = $request->session()->get('sign_in.email');

        if ($email === null) {
            return to_route('login');
        }

        $sendSignInLink($email);

        return to_route('login.check-email');
    }

    /**
     * Email the signed-in user a link that confirms it is them, for people with no password to confirm.
     */
    public function confirm(Request $request, SendSignInLink $sendSignInLink): RedirectResponse
    {
        $sendSignInLink($request->user()->email);

        return back()->with('status', __('We have emailed you a link. Open it to carry on.'));
    }

    /**
     * Sign the user in from an emailed link.
     *
     * Opening the link proves the user owns the email address, so it verifies the address and
     * counts as confirming their password. Users with two-factor authentication still have to
     * pass the challenge, which signs them in.
     */
    public function show(Request $request, User $user, string $hash): RedirectResponse
    {
        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (Auth::check() && ! $request->user()->is($user)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        SignInSuppression::lift($user->email);
        $request->session()->passwordConfirmed();

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put(['login.id' => $user->getKey(), 'login.remember' => true]);

            return to_route('two-factor.login');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
