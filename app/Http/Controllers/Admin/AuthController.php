<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $remember = $request->boolean('remember');

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $attempts = [
                ['email' => $loginInput, 'password' => $credentials['password']],
            ];
        } else {
            $attempts = [];
            if (Schema::hasColumn('users', 'username')) {
                $attempts[] = ['username' => $loginInput, 'password' => $credentials['password']];
            }
            $attempts[] = ['name' => $loginInput, 'password' => $credentials['password']];
        }

        foreach ($attempts as $attempt) {
            if (Auth::attempt($attempt, $remember)) {
                $request->session()->regenerate();

                return redirect()->intended('/admin/dashboard');
            }
        }

        return back()
            ->withInput($request->only('login', 'remember'))
            ->withErrors([
                'login' => 'Email / username atau kata sandi tidak sesuai.',
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}