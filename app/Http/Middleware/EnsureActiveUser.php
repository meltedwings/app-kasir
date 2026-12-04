<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Akun tidak aktif atau dinonaktifkan.'], 401);
            }

            return redirect()->route('login')->withErrors([
                'username' => 'Akun tidak aktif. Hubungi Owner toko.',
            ]);
        }

        return $next($request);
    }
}
