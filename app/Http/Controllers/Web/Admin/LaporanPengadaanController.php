<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPengadaanController extends Controller
{
    /**
     * Menampilkan daftar laporan pengadaan dengan filter mingguan, bulanan, dan tahunan.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $bulan = $request->input('bulan');
        $tahun = $request->input('tahun');

        $query = Tender::with([
            'penawaran.vendor',
            'penawaran.purchaseOrder'
        ])->latest();

        if ($filter === 'mingguan') {
            $query->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
        } elseif ($filter === 'bulanan' && $bulan && $tahun) {
            $query->whereMonth('created_at', $bulan)
                ->whereYear('created_at', $tahun);
        } elseif ($filter === 'tahunan' && $tahun) {
            $query->whereYear('created_at', $tahun);
        }

        $tenders = $query->get();

        return view('admin.laporanpengadaan.index', compact('tenders', 'filter', 'bulan', 'tahun'));
    }

    /**
     * Mengekspor laporan ke dalam file PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Tender::with(['penawaran.vendor', 'penawaran.purchaseOrder']);

        // Filter waktu (mingguan, bulanan, tahunan)
        if ($request->filled('filter')) {
            if ($request->filter === 'bulanan' && $request->filled('bulan') && $request->filled('tahun')) {
                $query->whereMonth('created_at', $request->bulan)
                    ->whereYear('created_at', $request->tahun);
            } elseif ($request->filter === 'mingguan') {
                $query->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);
            } elseif ($request->filter === 'tahunan' && $request->filled('tahun')) {
                $query->whereYear('created_at', $request->tahun);
            }
        }

        // Filter keyword (nama tender / vendor)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%$keyword%")
                    ->orWhereHas('penawaran.vendor', fn($v) => $v->where('company_name', 'like', "%$keyword%"));
            });
        }

        // Filter tanggal custom
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $tenders = $query->get();
        $periode = strtoupper($request->filter ?? 'SEMUA');

        $pdf = Pdf::loadView('admin.laporanpengadaan.pdf', compact('tenders', 'periode', 'request'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_pengadaan_' . now()->format('Ymd_His') . '.pdf');
    }
}
