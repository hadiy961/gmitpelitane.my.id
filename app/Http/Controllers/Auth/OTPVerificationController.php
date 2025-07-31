<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OTPVerificationController extends Controller
{
    /**
     * Verify OTP for email verification
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.size' => 'Kode OTP harus 6 digit.',
            'otp.regex' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Silakan login terlebih dahulu.']);
        }

        // Cek apakah sudah terverifikasi
        if ($user->hasVerifiedEmail()) {
            // Redirect based on user role
            if ($user->hasRole('admin')) {
                return redirect()->intended(route('dashboard'));
            }
            return redirect()->intended(route('publik.home'));
        }

        // Verify OTP
        if ($user->verifyEmailOTP($request->otp)) {
            // OTP valid, email terverifikasi
            return redirect()->intended($user->hasRole('admin') ? route('dashboard') : route('publik.home'))
                ->with('status', 'Email berhasil diverifikasi! Akun Anda sekarang aktif.');
        }

        // OTP invalid atau expired
        return back()->withErrors([
            'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan kirim ulang kode OTP.'
        ])->withInput();
    }
}
