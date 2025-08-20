<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aanwijzing;
use App\Models\Penawaran;


class AanwijzingController extends Controller
{
    /**
     * Menampilkan daftar aanwijzing yang relevan dengan vendor login.
     */
    public function index(Request $request)
    {
        $vendor = auth('vendor')->user();

        // Ambil semua tender yang diikuti vendor
        $tenderIds = Penawaran::where('vendor_id', $vendor->id)->pluck('tender_id');

        $aanwijzing = Aanwijzing::with(['tender', 'kehadiran'])
            ->whereIn('tender_id', $tenderIds)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('tender', function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('tanggal'), function ($query) use ($request) {
                $query->whereDate('tanggal', $request->tanggal);
            })
            ->when($request->has('belum_hadir'), function ($query) use ($vendor) {
                $query->whereDoesntHave('kehadiran', function ($q) use ($vendor) {
                    $q->where('vendor_id', $vendor->id);
                });
            })
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('vendor.aanwijzing.index', compact('aanwijzing'));
    }

    public function show($id)
    {
        $vendor = auth('vendor')->user();

        $aanwijzing = Aanwijzing::with('tender')->findOrFail($id);

        // Cek apakah vendor sudah hadir
        $kehadiran = $aanwijzing->kehadiran()
            ->where('vendor_id', $vendor->id)
            ->first();

        return view('vendor.aanwijzing.show', compact('aanwijzing', 'kehadiran'));
    }

    public function konfirmasiHadir($id)
    {
        $vendor = auth('vendor')->user();
        $aanwijzing = Aanwijzing::findOrFail($id);

        $aanwijzing->kehadiran()->updateOrCreate(
            ['vendor_id' => $vendor->id],
            ['hadir' => true]
        );

        return back()->with('success', 'Kehadiran Anda telah dikonfirmasi.');
    }
}
