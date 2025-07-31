<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            // Redirect based on user role after verification
            $user = $request->user();
            if ($user->hasRole('admin')) {
                return redirect()->intended(route('dashboard'));
            }
            return redirect()->intended(route('publik.home'));
        }

        return view('auth.verify-email');
    }
}
