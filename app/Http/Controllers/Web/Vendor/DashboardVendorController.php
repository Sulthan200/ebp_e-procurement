<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Tender;
use App\Models\Penawaran;

class DashboardVendorController extends Controller
{
    public function index()
    {
        $vendor = Auth::guard('vendor')->user();

        return view('dashboard.vendor', [
            'tenderCount' => Tender::where('status', 'dibuka')->count(),
            'penawaranCount' => Penawaran::where('vendor_id', $vendor->id)->count(),
        ]);
    }
}

