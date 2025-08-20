<?php

namespace App\Http\Controllers\Api\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pengajuan;
use Illuminate\Http\Request;
use App\Helpers\CodeGenerator;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    /**
     * Menampilkan semua pengajuan milik user login.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'karyawan') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return Pengajuan::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Menampilkan detail satu pengajuan.
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $pengajuan = Pengajuan::where('user_id', $user->id)->findOrFail($id);

        return response()->json($pengajuan);
    }

    /**
     * Membuat pengajuan baru.
     */
    public function store(Request $request)
    {
        try {
            $user = $request->user();

            $request->validate([
                'nama_barang' => 'required|string|max:255',
                'spesifikasi' => 'required|string',
                'kuantitas'   => 'required|integer|min:1',
                'alasan'      => 'nullable|string|max:255',
                'divisi'      => 'required|string|max:100',
                'dokumen'     => 'nullable|file|mimes:pdf,xlsx|max:2048',
            ]);

            $kode = CodeGenerator::generate('PRJ', 'pengajuan', 'kode_pengadaan');

            $dokumenPath = null;
            if ($request->hasFile('dokumen')) {
                $dokumenPath = $request->file('dokumen')->store('dokumen', 'public');
            }

            $pengajuan = Pengajuan::create([
                'user_id'        => $user->id,
                'kode_pengadaan' => $kode,
                'nama_barang'    => $request->nama_barang,
                'spesifikasi'    => $request->spesifikasi,
                'kuantitas'      => $request->kuantitas,
                'alasan'         => $request->alasan,
                'divisi'         => $request->divisi,
                'dokumen'        => $dokumenPath,
                'status_atasan'  => 'pending',
                'status_admin'   => 'draft',
            ]);

            return response()->json([
                'message' => 'Pengajuan berhasil',
                'data' => $pengajuan,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal membuat pengajuan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
