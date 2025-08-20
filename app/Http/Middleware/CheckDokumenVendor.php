<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckDokumenVendor
{
    public function handle(Request $request, Closure $next)
    {
        $vendor = Auth::guard('vendor')->user();
        $dokumen = $vendor?->dokumen;

        if (!$dokumen) {
            return redirect()->route('dashboard.vendor')
                ->with('status', '🚫 Anda belum mengunggah dokumen legalitas.');
        }

        // Cek apakah semua status dokumen valid
        $statusFields = [
            $dokumen->npwp_status,
            $dokumen->siup_status,
            $dokumen->tdp_status,
            $dokumen->akta_perusahaan_status,
            $dokumen->domisili_status,
            $dokumen->lainnya_status,
        ];

        // Jika ada yang bukan 'valid', tolak
        if (collect($statusFields)->contains(fn($s) => $s !== 'valid')) {
            return redirect()->route('dashboard.vendor')
                ->with('status', '⚠️ Dokumen Anda belum divalidasi atau masih tidak valid.');
        }

        return $next($request);
    }
}
