<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotVendor
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('vendor')->user();

        // Jika belum login sebagai vendor
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login sebagai vendor terlebih dahulu.');
        }

        // Validasi role vendor (opsional, bisa dihapus jika semua user di guard vendor adalah vendor)
        if ($user->role !== 'vendor') {
            Auth::guard('vendor')->logout();
            return redirect('/login')->with('error', 'Akses hanya untuk vendor.');
        }

        return $next($request);
    }
}
