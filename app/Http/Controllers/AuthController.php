<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogAktivitasHelper; // ✅ Ganti helper

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ✅ Log berhasil login
            LogAktivitasHelper::log('Login berhasil');

            switch (auth()->user()->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'manajer':
                    return redirect()->route('manajer.dashboard');
                case 'staff':
                    return redirect()->route('staff.dashboard');
            }
        }

        // ❌ Log jika login gagal
        LogAktivitasHelper::log('Login gagal dengan email: ' . $request->email);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        // ✅ Log saat logout
        LogAktivitasHelper::log('Logout');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
