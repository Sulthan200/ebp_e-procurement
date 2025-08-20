<?php

namespace App\Http\Controllers\Web\Vendor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\QueryException;
use App\Models\Penawaran;
use App\Models\Tender;
use App\Mail\NotifikasiPenawaranMasuk;
use App\Helpers\CodeGenerator;

class PenawaranController extends Controller
{
    public function index(Request $request)
    {
        $vendor = auth('vendor')->user();

        $query = Penawaran::with('tender')->where('vendor_id', $vendor->id);

        if ($request->has('status') && in_array($request->status, ['pending', 'diterima', 'ditolak'])) {
            $query->where('status', $request->status);
        }

        $penawaran = $query->orderBy('created_at', 'desc')->get();

        return view('vendor.penawaran.index', compact('penawaran'));
    }

    public function store(Request $request)
    {
        $vendor = auth('vendor')->user();
        logger('📥 METHOD STORE DIPANGGIL DARI VENDOR ID: ' . $vendor->id);

        $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'dokumen_administrasi' => 'required|file|mimes:pdf|max:5120',
            'dokumen_teknis' => 'required|file|mimes:pdf|max:5120',
            'dokumen_harga' => 'required|file|mimes:pdf|max:5120',
        ]);

        $tender = Tender::findOrFail($request->tender_id);

        if (now()->gt($tender->batas_akhir)) {
            logger('⏰ Batas waktu tender sudah lewat.');
            return back()->with('error', 'Batas waktu tender telah berakhir.');
        }

        $kode = CodeGenerator::generate('PEN', 'penawaran', 'kode_penawaran');
        logger('📦 Kode Penawaran: ' . $kode);

        try {
            $folder = "penawaran/{$vendor->id}/{$tender->id}";
            $adminFile = $request->file('dokumen_administrasi');
            $teknisFile = $request->file('dokumen_teknis');
            $hargaFile = $request->file('dokumen_harga');

            $adminPath = $folder . '/administrasi_' . time() . '.' . $adminFile->getClientOriginalExtension();
            $teknisPath = $folder . '/teknis_' . time() . '.' . $teknisFile->getClientOriginalExtension();
            $hargaPath = $folder . '/harga_' . time() . '.' . $hargaFile->getClientOriginalExtension();

            $adminFile->move(public_path($folder), basename($adminPath));
            $teknisFile->move(public_path($folder), basename($teknisPath));
            $hargaFile->move(public_path($folder), basename($hargaPath));

            $penawaran = Penawaran::create([
                'kode_penawaran' => $kode,
                'vendor_id' => $vendor->id,
                'tender_id' => $tender->id,
                'dokumen_administrasi' => $adminPath,
                'dokumen_teknis' => $teknisPath,
                'dokumen_harga' => $hargaPath,
            ]);

            logger('✅ Penawaran berhasil disimpan dengan ID: ' . $penawaran->id);
        } catch (\Exception $e) {
            logger()->error('❌ Gagal simpan penawaran: ' . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan penawaran.');
        }

        return redirect()->route('vendor.tender.detail', $tender->id)
            ->with('penawaran_berhasil', true);
    }



    public function show($id)
    {
        $vendor = auth('vendor')->user();

        $penawaran = Penawaran::with(['tender', 'evaluasi'])
            ->where('vendor_id', $vendor->id)
            ->findOrFail($id);

        return view('vendor.penawaran.detail', compact('penawaran'));
    }

    public function edit($id)
    {
        $vendor = auth('vendor')->user();

        $penawaran = Penawaran::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        if ($penawaran->status !== 'pending') {
            return redirect()->route('vendor.penawaran.index')
                ->with('error', 'Penawaran tidak dapat diedit karena sudah dievaluasi.');
        }

        return view('vendor.penawaran.edit', compact('penawaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dokumen_administrasi' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_teknis' => 'nullable|file|mimes:pdf|max:5120',
            'dokumen_harga' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $vendor = auth('vendor')->user();

        $penawaran = Penawaran::where('vendor_id', $vendor->id)
            ->findOrFail($id);

        if ($penawaran->status !== 'pending') {
            return redirect()->route('vendor.penawaran.index')
                ->with('error', 'Penawaran tidak dapat diperbarui karena sudah dievaluasi.');
        }

        $folder = "penawaran/{$vendor->id}/{$penawaran->tender_id}";

        if ($request->hasFile('dokumen_administrasi')) {
            $file = $request->file('dokumen_administrasi');
            $path = $folder . '/administrasi_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path($folder), basename($path));
            $penawaran->dokumen_administrasi = $path;
        }

        if ($request->hasFile('dokumen_teknis')) {
            $file = $request->file('dokumen_teknis');
            $path = $folder . '/teknis_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path($folder), basename($path));
            $penawaran->dokumen_teknis = $path;
        }

        if ($request->hasFile('dokumen_harga')) {
            $file = $request->file('dokumen_harga');
            $path = $folder . '/harga_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path($folder), basename($path));
            $penawaran->dokumen_harga = $path;
        }

        $penawaran->save();

        return redirect()->route('vendor.penawaran.index')->with('success', 'Penawaran berhasil diperbarui.');
    }
}
