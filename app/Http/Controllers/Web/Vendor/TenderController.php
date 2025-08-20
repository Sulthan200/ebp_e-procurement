<?php

namespace App\Http\Controllers\Web\Vendor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\Penawaran;

class TenderController extends Controller
{
    /**
     * Menampilkan daftar tender yang terbuka dengan fitur pencarian dan filter kategori.
     */
    public function index(Request $request)
    {
        $query = Tender::where('status', 'dibuka');

        // Filter berdasarkan nama tender
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan kategori tender
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $tenders = $query->orderBy('batas_akhir', 'asc')->get();

        // Ambil daftar kategori unik untuk filter dropdown
        $kategoriList = Tender::select('kategori')->distinct()->pluck('kategori');

        return view('vendor.tender.index', compact('tenders', 'kategoriList'));
    }

    /**
     * Menampilkan detail dari satu tender berdasarkan ID.
     * Sekaligus mengecek apakah vendor sudah mengirimkan penawaran.
     */
    public function show($id)
    {
        $tender = Tender::findOrFail($id);
        $vendor = auth('vendor')->user();

        // Cek apakah vendor sudah mengirim penawaran
        $penawaran = Penawaran::where('vendor_id', $vendor->id)
            ->where('tender_id', $tender->id)
            ->first();

        return view('vendor.tender.detail', compact('tender', 'penawaran'));
    }
}
