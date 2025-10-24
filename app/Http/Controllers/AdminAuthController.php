<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form or dashboard if already logged in
     */
    public function showLoginOrDashboard()
    {
        if (auth()->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Show admin login form
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if user exists and is admin
        $user = User::where('email', $credentials['email'])->first();
        
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // Check if this is the admin user
            if ($user->email === 'mendwellnessadmin@gmail.com') {
                Auth::login($user);
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
            } else {
                return back()->withErrors(['email' => 'Akses ditolak. Hanya admin yang diizinkan.']);
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    /**
     * Handle admin logout
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin')->with('success', 'Logout berhasil!');
    }
}