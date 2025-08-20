<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penawaran;
use App\Models\Tender;
use Illuminate\Http\Request;

class ReviewPenawaranAdminController extends Controller
{
    public function index(Request $request)
    {
        $tenders = Tender::all();
        $tenderId = $request->get('tender_id');

        $penawaran = Penawaran::with(['tender', 'vendor', 'evaluasi'])
            ->when($tenderId, fn($query) => $query->where('tender_id', $tenderId))
            ->get()
            ->sortByDesc(fn($p) => $p->evaluasi->total_nilai ?? 0)
            ->values();

        return view('admin.penawaran.index', compact('penawaran', 'tenders', 'tenderId'));
    }

    public function show($id)
    {
        $penawaran = Penawaran::with(['tender', 'vendor', 'evaluasi'])->findOrFail($id);
        return view('admin.penawaran.show', compact('penawaran'));
    }

    public function histori($tenderId)
    {
        $penawarans = Penawaran::with('vendor')
            ->where('tender_id', $tenderId)
            ->orderBy('vendor_id')
            ->orderBy('created_at')
            ->get();

        return view('admin.penawaran.histori', compact('penawarans'));
    }

    public function tolak($id)
    {
        $penawaran = Penawaran::findOrFail($id);

        if ($penawaran->status === 'ditolak') {
            return back()->with('error', 'Penawaran sudah ditolak.');
        }

        $penawaran->update(['status' => 'ditolak']);

        return back()->with('success', 'Penawaran berhasil ditolak.');
    }

}
