<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;

class POController extends Controller
{
    /**
     * Menampilkan daftar PO untuk vendor login
     */
    public function index(Request $request)
    {
        $vendor = auth('vendor')->user();

        $query = PurchaseOrder::with('penawaran.tender')
            ->whereHas('penawaran', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            });

        // 🔍 Filter nama tender
        if ($request->filled('search')) {
            $query->whereHas('penawaran.tender', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        // 📅 Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        // 📆 Filter tahun
        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $poList = $query->orderBy('created_at', 'desc')->get();

        // Ambil daftar tahun unik dari tabel PO
        $tahunList = PurchaseOrder::selectRaw('YEAR(created_at) as tahun')
            ->distinct()
            ->pluck('tahun');

        return view('vendor.po.index', compact('poList', 'tahunList'));
    }

    /**
     * Export daftar PO vendor ke PDF (daftar semua PO)
     */
    public function exportPdf(Request $request)
    {
        $vendor = auth('vendor')->user();

        $poList = PurchaseOrder::with('penawaran.tender')
            ->whereHas('penawaran', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('vendor.po.pdf', compact('poList', 'vendor'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('daftar-po-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Menampilkan detail 1 PO ke view HTML biasa
     */
    public function show($id)
    {
        $vendor = auth('vendor')->user();

        $po = PurchaseOrder::with('penawaran.tender')
            ->whereHas('penawaran', function ($q) use ($vendor) {
                $q->where('vendor_id', $vendor->id);
            })
            ->findOrFail($id);

        return view('vendor.po.show', compact('po'));
    }

    /**
     * Export PDF versi detail PO (1 file per PO)
     */
    public function exportDetailPdf($id)
    {
        $vendor = auth('vendor')->user();

        $po = PurchaseOrder::with(['penawaran.tender', 'penawaran.vendor'])
            ->whereHas('penawaran.vendor', function ($q) use ($vendor) {
                $q->where('id', $vendor->id); // ⛔ Hanya miliknya
            })
            ->findOrFail($id);

        $pdf = Pdf::loadView('vendor.po.pdf_detail', compact('po'))
            ->setPaper('A4');

        return $pdf->download('PO_' . $po->kode_po . '.pdf');
    }
}
