<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\Admin\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\CodeGenerator;

class TenderAdminController extends Controller
{
    public function index(Request $request)
    {
        // Tutup tender otomatis jika melewati batas akhir
        Tender::where('status', 'dibuka')
            ->whereDate('batas_akhir', '<', now())
            ->update([
                'status' => 'ditutup'
            ]);

        $status = $request->get('status');

        $tenders = Tender::when($status === 'arsip', function ($query) {
                return $query->where('status', 'gagal');
            })
            ->when($status && $status !== 'all' && $status !== 'arsip', function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when(!$status || $status === 'all', function ($query) {
                return $query;
            })
            ->with('pengajuan') // ✅ Eager load pengajuan
            ->get();

        return view('admin.tender.index', compact('tenders', 'status'));
    }

    public function create()
    {
        // ✅ Ambil hanya pengajuan yang disetujui atasan dan belum punya tender
        $pengajuans = Pengajuan::where('status_atasan', 'disetujui')
            ->whereDoesntHave('tender')
            ->latest()
            ->get();

        return view('admin.tender.create', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengajuan_id' => 'required|exists:pengajuan,id',
            'nama' => 'required|string',
            'kategori' => 'required|string',
            'divisi_peminta' => 'required|string',
            'nilai_estimasi' => 'required|numeric',
            'batas_akhir' => 'required|date',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,docx,xlsx',
            'deskripsi' => 'nullable|string',
        ]);

        $kodeTender = CodeGenerator::generate('TDR', 'tenders', 'kode_tender');

        $dokumenPath = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPath = $request->file('dokumen_pendukung')->store('dokumen', 'public');
        }

        Tender::create([
            'pengajuan_id' => $request->pengajuan_id, // ✅ relasi ke pengajuan
            'kode_tender' => $kodeTender,
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'divisi_peminta' => $request->divisi_peminta,
            'nilai_estimasi' => $request->nilai_estimasi,
            'batas_akhir' => $request->batas_akhir,
            'dokumen_pendukung' => $dokumenPath,
            'deskripsi' => $request->deskripsi,
            'status' => 'dibuka',
        ]);

        return redirect()->route('admin.tender.index')->with('success', 'Tender berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tender = Tender::with('pengajuan')->findOrFail($id);

        return view('admin.tender.edit', compact('tender'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_tender' => 'required|string|max:100',
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'divisi_peminta' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'nilai_estimasi' => 'required|numeric',
            'batas_akhir' => 'required|date',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,docx,xlsx',
            'status' => 'required|in:draft,dibuka,ditutup,gagal,selesai',
        ]);

        $tender = Tender::findOrFail($id);

        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPath = $request->file('dokumen_pendukung')->store('dokumen', 'public');
            $tender->dokumen_pendukung = $dokumenPath;
        }

        $tender->kode_tender = $request->kode_tender;
        $tender->nama = $request->nama;
        $tender->kategori = $request->kategori;
        $tender->divisi_peminta = $request->divisi_peminta;
        $tender->nilai_estimasi = $request->nilai_estimasi;
        $tender->batas_akhir = $request->batas_akhir;
        $tender->deskripsi = $request->deskripsi;
        $tender->status = $request->status;
        $tender->save();

        return redirect()->route('admin.tender.index')->with('success', 'Tender berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tender = Tender::findOrFail($id);

        if ($tender->dokumen_pendukung) {
            Storage::disk('public')->delete($tender->dokumen_pendukung);
        }

        $tender->delete();

        return redirect()->route('admin.tender.index')->with('success', 'Tender berhasil dihapus.');
    }

    public function show($id)
    {
        $tender = Tender::with('pengajuan')->findOrFail($id);

        return view('admin.tender.show', compact('tender'));
    }
}
