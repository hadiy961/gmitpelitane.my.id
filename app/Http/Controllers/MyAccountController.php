<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Notifications\EmailOTPNotification;

class MyAccountController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('dashboard.my-account.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'gender' => 'nullable|in:L,P',
            'address' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $user->update($validated);

        return redirect()->route('my-account.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()->route('my-account.index')->with('success', 'Password berhasil diperbarui.');
    }

    public function requestEmailChange(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'new_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        // Generate OTP for email change
        $otp = $user->generateEmailChangeOTP($validated['new_email']);

        // Send OTP to new email
        \Mail::to($validated['new_email'])->send(new \App\Mail\EmailChangeOTP($otp, $validated['new_email']));

        return redirect()->route('my-account.verify-email-change')->with('success', 'Kode OTP telah dikirim ke email baru Anda.');
    }

    public function showVerifyEmailChange()
    {
        if (!session('new_email')) {
            return redirect()->route('my-account.index')->with('error', 'Tidak ada permintaan perubahan email yang aktif.');
        }

        return view('dashboard.my-account.verify-email-change');
    }

    public function verifyEmailChange(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        if ($user->verifyEmailChangeOTP($validated['otp'])) {
            return redirect()->route('my-account.index')->with('success', 'Email berhasil diperbarui.');
        }

        return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kadaluarsa.']);
    }

    public function resendEmailChangeOTP()
    {
        $user = auth()->user();
        $newEmail = session('new_email');

        if (!$newEmail) {
            return redirect()->route('my-account.index')->with('error', 'Tidak ada permintaan perubahan email yang aktif.');
        }

        $otp = $user->generateEmailChangeOTP($newEmail);
        \Mail::to($newEmail)->send(new \App\Mail\EmailChangeOTP($otp, $newEmail));

        return back()->with('success', 'Kode OTP baru telah dikirim.');
    }

    public function cancelEmailChange()
    {
        $user = auth()->user();

        $user->update([
            'email_otp' => null,
            'email_otp_expires_at' => null,
        ]);

        session()->forget('new_email');

        return redirect()->route('my-account.index')->with('success', 'Permintaan perubahan email dibatalkan.');
    }
}
