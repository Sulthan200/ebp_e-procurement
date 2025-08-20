<?php

namespace App\Http\Controllers\Api\Atasan;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pengajuan;
use Illuminate\Http\Request;

class VerifikasiPengajuanController extends Controller
{
    // Ambil semua pengajuan dengan status_atasan = 'pending'
    public function index()
    {
        $pengajuan = Pengajuan::where('status_atasan', 'pending')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($pengajuan);
    }

    // Verifikasi pengajuan: disetujui / ditolak
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status_atasan' => 'required|in:disetujui,ditolak',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status_atasan = $request->status_atasan;
        $pengajuan->save();

        return response()->json([
            'message' => 'Status pengajuan berhasil diperbarui',
            'data' => $pengajuan
        ]);
    }
}
