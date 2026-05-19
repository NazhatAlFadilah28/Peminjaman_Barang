<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('Login.index');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $role = $request->input('role', 'pelanggan');

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Check if trying to login as admin
            if ($role === 'admin') {
                if ($user->role !== 'admin') {
                    return back()->withErrors([
                        'email' => 'Akun ini bukan akun admin.',
                    ])->onlyInput('email');
                }
            } else {
                // For pelanggan, check if trying to use admin account
                if ($user->role === 'admin') {
                    return back()->withErrors([
                        'email' => 'Silakan login sebagai admin menggunakan tab yang sesuai.',
                    ])->onlyInput('email');
                }
            }
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/dashboard');
            } else {
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
