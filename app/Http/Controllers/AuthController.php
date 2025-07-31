<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi & login logic
        // ...
        return redirect()->intended('/dashboard');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi & register logic
        // ...
        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        // Auth::logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        // return redirect()->route('logout');
        return view('auth.logout');
    }

    public function showLockScreen()
    {
        return view('auth.lock-screen');
    }

    public function unlock(Request $request)
    {
        // Validasi unlock
        // ...
        return redirect('/dashboard');
    }

    public function showLoginPin()
    {
        return view('auth.login-pin');
    }

    public function loginWithPin(Request $request)
    {
        // Login dengan PIN
        // ...
        return redirect('/dashboard');
    }

    public function showRecoverForm()
    {
        return view('auth.recover');
    }

    public function recover(Request $request)
    {
        // Logic reset password
        // ...
        return redirect()->route('login');
    }

    public function showCreatePasswordForm()
    {
        return view('auth.createpwd');
    }

    public function createPassword(Request $request)
    {
        // Simpan password baru
        // ...
        return redirect()->route('login');
    }

    public function showDeactiveAccount()
    {
        return view('auth.deactive');
    }

    public function deactivate(Request $request)
    {
        // Deaktivasi akun
        // ...
        return redirect()->route('login');
    }

    public function showMailConfirm()
    {
        return view('auth.mail-confirm');
    }

    public function confirmMail(Request $request)
    {
        // Konfirmasi email logic
        // ...
        return redirect()->route('login');
    }

    public function showTwoFactorForm()
    {
        return view('auth.two-factor');
    }

    public function verifyTwoFactor(Request $request)
    {
        // Verifikasi 2FA
        // ...
        return redirect('/dashboard');
    }
}
