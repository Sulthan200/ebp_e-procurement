<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Penawaran;

class CheckPenawaranDiterima
{
    public function handle(Request $request, Closure $next)
    {
        $penawaranId = $request->route('penawaran') ?? $request->route('id');
        $penawaran = Penawaran::find($penawaranId);

        if (!$penawaran || $penawaran->status !== 'menang') {
            abort(403, 'Akses ditolak. Penawaran belum diterima.');
        }

        return $next($request);
    }
}
