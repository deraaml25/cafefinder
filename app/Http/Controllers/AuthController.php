<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Rate limiting: max 4 percobaan gagal (percobaan ke-5 diblokir) selama 5 menit
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 4)) {
            return back()->withErrors([
                'email' => 'Akun terkunci sementara selama 5 menit',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            ActivityLog::record(
                'login',
                Auth::id(),
                User::class,
                Auth::id()
            );

            return redirect()->intended('/');
        }

        RateLimiter::hit($throttleKey, 300); // blokir selama 5 menit (300 detik)

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',      // min 1 huruf kapital
                'regex:/[a-z]/',      // min 1 huruf kecil
                'regex:/[0-9]/',      // min 1 angka
                'regex:/[@$!%*#?&^]/',// min 1 simbol
            ],
        ], [
            'password.min' => 'Password minimal 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol!',
            'password.regex' => 'Password minimal 8 karakter, harus ada huruf kapital, huruf kecil, angka, dan simbol!',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'member',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}