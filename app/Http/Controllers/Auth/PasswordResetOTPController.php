<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\PasswordResetOTPNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PasswordResetOTPController extends Controller
{
    /**
     * Show the form for requesting password reset OTP.
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset OTP to user's email.
     */
    public function sendOTP(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan di sistem kami.'
            ])->withInput();
        }

        // Generate dan kirim OTP
        $otp = $user->generatePasswordResetOTP();
        $user->notify(new PasswordResetOTPNotification($otp));

        // Store email in session and redirect to OTP verification
        $request->session()->put('password_reset_email', $user->email);

        return redirect()->route('password.otp.form')
            ->with('status', 'Kode OTP reset password telah dikirim ke email Anda.');
    }

    /**
     * Show the OTP verification form.
     */
    public function showOTPForm(Request $request)
    {
        $email = $request->session()->get('password_reset_email');

        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset password telah berakhir. Silakan mulai ulang.']);
        }

        return view('auth.verify-password-otp', compact('email'));
    }

    /**
     * Verify OTP and show new password form.
     */
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.size' => 'Kode OTP harus 6 digit.',
            'otp.regex' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        if (!$user->verifyPasswordResetOTP($request->otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.'
            ])->withInput();
        }

        // Store verified email in session for password reset
        $request->session()->put('password_reset_verified_email', $user->email);
        $request->session()->put('password_reset_verified_at', now());

        return redirect()->route('password.create')->with('status', 'OTP berhasil diverifikasi. Silakan buat password baru.');
    }

    /**
     * Show the new password creation form.
     */
    public function showCreatePasswordForm(Request $request)
    {
        $email = $request->session()->get('password_reset_verified_email');
        $verifiedAt = $request->session()->get('password_reset_verified_at');

        if (!$email || !$verifiedAt || now()->diffInMinutes($verifiedAt) > 15) {
            $request->session()->forget(['password_reset_verified_email', 'password_reset_verified_at']);
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset password telah berakhir. Silakan mulai ulang.']);
        }

        return view('auth.reset-password-new', compact('email'));
    }

    /**
     * Reset the user's password.
     */
    public function resetPassword(Request $request)
    {
        $email = $request->session()->get('password_reset_verified_email');
        $verifiedAt = $request->session()->get('password_reset_verified_at');

        if (!$email || !$verifiedAt || now()->diffInMinutes($verifiedAt) > 15) {
            $request->session()->forget(['password_reset_verified_email', 'password_reset_verified_at']);
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset password telah berakhir. Silakan mulai ulang.']);
        }

        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        // Update password dan bersihkan OTP
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $user->clearPasswordResetOTP();

        // Clear session
        $request->session()->forget(['password_reset_verified_email', 'password_reset_verified_at']);

        return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }
}
