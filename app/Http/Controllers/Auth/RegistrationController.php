<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\SendSignInLink;
use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\Controller;
use App\Models\SignInSuppression;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RegistrationController extends Controller
{
    /**
     * Show the sign-up form.
     */
    public function create(): Response
    {
        return Inertia::render('auth/register');
    }

    /**
     * Create the account and email a sign-in link, which verifies the address when opened.
     */
    public function store(Request $request, CreateNewUser $createNewUser, SendSignInLink $sendSignInLink): RedirectResponse
    {
        $user = $createNewUser->create($request->only('name', 'email'));

        SignInSuppression::lift($user->email);
        $sendSignInLink($user->email);

        $request->session()->put('sign_in.email', $user->email);

        return to_route('login.check-email');
    }
}
