<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor\Vendor;
use App\Models\Tender;
use App\Models\PurchaseOrder;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $searchBy = $request->get('searchBy', 'nama');
        $searchValue = $request->get('searchValue');

        $vendors = [];

        if ($searchValue) {
            $vendors = Vendor::where(function ($query) use ($searchBy, $searchValue) {
                if ($searchBy === 'npwp') {
                    $query->where('npwp', 'like', '%' . $searchValue . '%');
                } else {
                    $query->where('company_name', 'like', '%' . $searchValue . '%');
                }
            })->get();
        }

        return view('home', [
            'vendorCount' => Vendor::count(),
            'tenderAktif' => Tender::where('status', 'dibuka')->count(),
            'poCount'     => PurchaseOrder::count(),
            'vendors'     => $vendors,
        ]);
    }

    // Opsional: endpoint AJAX jika kamu tetap ingin mendukung pencarian via JS
    public function searchVendor(Request $request)
    {
        $by = $request->query('by');
        $keyword = $request->query('q');

        $query = Vendor::query();
        if ($by === 'nama') {
            $query->where('company_name', 'like', '%' . $keyword . '%');
        } elseif ($by === 'npwp') {
            $query->where('npwp', 'like', '%' . $keyword . '%');
        }

        return response()->json($query->get(['company_name', 'npwp', 'email']));
    }
}
