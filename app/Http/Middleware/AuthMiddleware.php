<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->guest(route('admin.login'));
        }

        $user = Auth::user();
        $isAdmin = (isset($user->role) && $user->role === 'admin')
            || (isset($user->is_admin) && (bool) $user->is_admin);

        if (! $isAdmin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'login' => 'Akun Anda tidak terdaftar sebagai admin.',
                ]);
        }

        return $next($request);
    }
}