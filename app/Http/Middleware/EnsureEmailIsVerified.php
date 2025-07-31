<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip verification check for certain routes
        $exemptRoutes = [
            'verification.notice',
            'verification.verify',
            'verification.verify.otp',
            'verification.send',
            'logout',
            'login',
            'register',
            'password.request',
            'password.send.otp',
            'password.otp.form',
            'password.verify.otp',
            'password.create',
            'password.update',
            'password.email',
            'password.reset',
            'password.store',
        ];

        // Skip check if current route is exempt
        if (in_array($request->route()->getName(), $exemptRoutes)) {
            return $next($request);
        }

        // Skip check for guest users
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // If user email is not verified, redirect to verification page
        if (!$user->hasVerifiedEmail()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Email Anda belum terverifikasi. Silakan verifikasi email terlebih dahulu.'
                ], 403);
            }

            return redirect()->route('verification.notice')->with('verification_required', true);
        }

        return $next($request);
    }
}
