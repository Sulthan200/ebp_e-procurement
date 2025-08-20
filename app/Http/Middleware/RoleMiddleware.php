<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah pengguna login melalui guard 'web' (default)
        $user = Auth::guard('web')->user();

        // Jika tidak ada user login di guard web, coba guard vendor
        if (!$user) {
            $user = Auth::guard('vendor')->user();
        }

        // Jika tetap tidak ada user, tolak akses
        if (!$user) {
            abort(403, '🚫 Anda tidak memiliki akses.');
        }

        // Jika role tidak cocok
        if (!in_array($user->role, $roles)) {
            abort(403, '🚫 Akses ditolak. Peran tidak sesuai.');
        }

        return $next($request);
    }
}
