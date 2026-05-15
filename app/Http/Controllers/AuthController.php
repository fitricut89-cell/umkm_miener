<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{

    // =====================================================
    // SHOW LOGIN
    // =====================================================

    public function showLogin()
    {
        // Kalau sudah login
        if (Auth::check()) {

            $user = Auth::user();

            // Owner ke dashboard
            if ($user->role == 'owner') {

                return redirect()->route('dashboard');
            }

            // Customer ke dashboard customer
            if ($user->role == 'customer') {

                return redirect()
                    ->route('customer.dashboard')
                    ->with('success', 'Selamat datang Customer!');
            }
        }

        return view('auth.login');
    }


    // =====================================================
    // SHOW REGISTER
    // =====================================================

    public function showRegister()
    {
        return view('auth.register');
    }


    // =====================================================
    // LOGIN
    // =====================================================

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // OWNER
            if ($user->role == 'owner') {

                return redirect()
                    ->route('dashboard')
                    ->with('success', 'Selamat datang Owner!');
            }

            // CUSTOMER
            if ($user->role == 'customer') {

                return redirect()
                    ->route('katalog.index')
                    ->with('success', 'Selamat datang Customer!');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Role tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }


    // =====================================================
    // REGISTER
    // =====================================================

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'customer'
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Akun berhasil dibuat.');
    }


    // =====================================================
    // LOGOUT
    // =====================================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah logout.');
    }
}