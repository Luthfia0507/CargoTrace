<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['login']);

        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (
            !$user ||
            !Auth::attempt([
                'email' => $user->email,
                'password' => $data['password'],
            ])
        ) {
            return back()
                ->withErrors([
                    'login' => 'Username/email atau password yang dimasukkan salah.',
                ])
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        $authenticatedUser = Auth::user();

        if (!$authenticatedUser->role) {
            Auth::logout();

            return back()
                ->withErrors([
                    'login' => 'Akun belum memiliki role.',
                ])
                ->onlyInput('login');
        }

        $role = strtolower($authenticatedUser->role->name);

        if ($role === 'customer' && !$authenticatedUser->customer) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'login' => 'Akun Customer belum terhubung dengan data pelanggan.',
                ])
                ->onlyInput('login');
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Selamat datang di CargoTrace!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}