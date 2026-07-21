<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        if (Auth::guard('web')->check() || Auth::guard('alumni')->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle authentication attempt.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username atau NISN wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = $request->input('username');
        $password = $request->input('password');

        // Check if user exists in users table (Admin)
        $admin = \App\Models\User::where('username', $loginInput)->first();

        if ($admin) {
            if (Auth::guard('web')->attempt(['username' => $loginInput, 'password' => $password], $request->has('remember'))) {
                $request->session()->regenerate();

                // Record login history
                \App\Models\LoginHistory::create([
                    'user_id' => Auth::guard('web')->id(),
                ]);

                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Selamat datang, ' . Auth::guard('web')->user()->nama);
            }
        } else {
            // Check if user exists in alumnis table (Alumni)
            $alumni = \App\Models\Alumni::where('nisn', $loginInput)->first();

            if ($alumni) {
                if (Auth::guard('alumni')->attempt(['nisn' => $loginInput, 'password' => $password], $request->has('remember'))) {
                    $request->session()->regenerate();

                    // Record login history for alumni
                    \App\Models\LoginHistory::create([
                        'alumni_id' => Auth::guard('alumni')->id(),
                    ]);

                    return redirect()->intended(route('dashboard'))
                        ->with('success', 'Selamat datang, ' . Auth::guard('alumni')->user()->nama);
                }
            } else {
                return back()->withErrors([
                    'username' => 'tidak dapat login karena username belum terdaftar',
                ])->onlyInput('username');
            }
        }

        return back()->withErrors([
            'password' => 'Password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        
        if (Auth::guard('alumni')->check()) {
            Auth::guard('alumni')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
