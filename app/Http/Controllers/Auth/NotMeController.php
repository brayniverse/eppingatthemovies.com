<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SignInSuppression;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotMeController extends Controller
{
    /**
     * Ask the owner of an email address to confirm a sign-in attempt was not them.
     *
     * Saying so takes a button press, so email scanners opening the link change nothing.
     */
    public function show(Request $request): Response
    {
        return Inertia::render('auth/not-me', [
            'email' => $request->query('email'),
            'action' => $request->fullUrl(),
        ]);
    }

    /**
     * Stop emailing the address about sign-in attempts.
     */
    public function store(Request $request): RedirectResponse
    {
        SignInSuppression::suppress((string) $request->query('email'));

        return to_route('login')->with('status', __('Thanks for letting us know. We will not email you about sign-in attempts again.'));
    }
}
