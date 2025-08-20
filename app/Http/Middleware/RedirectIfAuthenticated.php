<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string[]  ...$guards
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                // Redirect khusus untuk guard vendor
                if ($guard === 'vendor') {
                    return redirect('/vendor/dashboard');
                }

                // Redirect berdasarkan role user (guard web/default)
                switch ($user->role) {
                    case 'admin':
                        return redirect('/admin/dashboard');
                    case 'atasan':
                        return redirect('/dashboard/atasan');
                    case 'karyawan':
                        return redirect('/dashboard/karyawan');
                    default:
                        return redirect('/'); // fallback
                }
            }
        }

        return $next($request);
    }
}
