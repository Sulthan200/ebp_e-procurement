<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor\Vendor;
use App\Models\Tender;
use App\Models\Penawaran;
use App\Models\Admin\Pengajuan;
use App\Models\PurchaseOrder;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Vendor berdasarkan status approval
        $vendorDisetujui = Vendor::where('approval_status', 'approved')->count();
        $vendorDitolak = Vendor::where('approval_status', 'rejected')->count();
        $vendorMenunggu = Vendor::where('approval_status', 'pending')->count();
        $vendorCount = $vendorDisetujui + $vendorDitolak + $vendorMenunggu;

        // Tender aktif
        $tenderCount = Tender::where('status', 'dibuka')->count();

        // Total penawaran dan PO berdasarkan relasi
        $penawaranCount = Penawaran::count();
        $poCount = Penawaran::has('purchaseOrder')->count();

        // Proyek pengajuan (pengadaan)
        $pengajuanAktif = Pengajuan::where('status_admin', 'proses')->count();
        $pengajuanSelesai = Pengajuan::where('status_admin', 'selesai')->count();

        // PO langsung (tanpa relasi)
        $poLangsungCount = PurchaseOrder::count();

        return view('dashboard.admin', compact(
            'vendorCount',
            'vendorDisetujui',
            'vendorDitolak',
            'vendorMenunggu',
            'tenderCount',
            'penawaranCount',
            'poCount',
            'pengajuanAktif',
            'pengajuanSelesai',
            'poLangsungCount'
        ))->with('success_login', true);
    }
}
