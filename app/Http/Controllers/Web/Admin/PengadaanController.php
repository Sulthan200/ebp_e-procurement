<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Pengajuan;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    /**
     * Tampilkan semua pengajuan yang sudah disetujui atasan.
     */
    public function index()
    {
        $pengajuan = Pengajuan::where('status_atasan', 'disetujui')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.pengadaan.index', compact('pengajuan'));
    }

    /**
     * Tampilkan detail pengajuan berdasarkan ID.
     */
    public function show($id)
    {
        $item = Pengajuan::findOrFail($id);
        return view('admin.pengadaan.show', compact('item'));
    }

    /**
     * Ubah status pengajuan oleh admin.
     * Hanya dari status_admin → proses → selesai.
     */
    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status_admin' => 'required|in:proses,selesai',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->status_admin = $request->status_admin;
        $pengajuan->save();

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
