<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\EvaluasiPenawaran;
use App\Models\Penawaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EvaluasiPenawaranController extends Controller
{
    public function index(Request $request)
    {
        $evaluasiList = EvaluasiPenawaran::with(['tender', 'vendor', 'penawaran'])->latest()->get();
        $penawarans = null;
        $tenderId = $request->tender_id;

        if ($tenderId) {
            $penawarans = Penawaran::with(['vendor', 'evaluasi', 'tender'])
                ->where('tender_id', $tenderId)
                ->get();

            $totalPeserta = $penawarans->count();

            // ✅ Jika hanya satu peserta, otomatis menang
            if ($totalPeserta === 1) {
                $penawaran = $penawarans->first();
                $evaluasi = $penawaran->evaluasi;

                if ($evaluasi && $evaluasi->total_nilai !== null && $penawaran->status !== 'menang') {
                    $penawaran->update(['status' => 'menang']);

                    $penawaran->tender?->update([
                        'status' => 'ditutup',
                        'is_archived' => true,
                    ]);
                }
            }

            // ✅ Urutkan berdasarkan evaluasi & beri status diterima
            $evaluasiBerbobot = EvaluasiPenawaran::where('tender_id', $tenderId)
                ->whereNotNull('total_nilai')
                ->orderByDesc('total_nilai')
                ->get();

            $sudahAdaStatus = Penawaran::where('tender_id', $tenderId)
                ->whereIn('status', ['menang', 'diterima'])
                ->exists();

            if (!$sudahAdaStatus && $evaluasiBerbobot->count() === $totalPeserta && $evaluasiBerbobot->isNotEmpty()) {
                foreach ($evaluasiBerbobot as $e) {
                    if ($e->penawaran->status === 'pending') {
                        $e->penawaran->update(['status' => 'diterima']);
                    }
                }
            }
        }

        return view('admin.evaluasi.index', compact('evaluasiList', 'penawarans', 'tenderId'));
    }

    public function edit($id)
    {
        $penawaran = Penawaran::with(['vendor', 'tender'])->findOrFail($id);
        return view('admin.evaluasi.edit', compact('penawaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_teknis' => 'required|numeric|min:0|max:100',
            'nilai_harga' => 'required|numeric|min:0|max:100',
            'catatan_admin' => 'nullable|string',
        ]);

        $penawaran = Penawaran::with(['vendor', 'tender'])->findOrFail($id);
        $existingEvaluasi = EvaluasiPenawaran::where('penawaran_id', $penawaran->id)->first();

        if ($existingEvaluasi && $existingEvaluasi->total_nilai !== null) {
            return redirect()->route('admin.evaluasi.index', ['tender_id' => $penawaran->tender_id])
                ->with('error', 'Evaluasi hanya bisa dilakukan sekali. Data sudah pernah diisi.');
        }

        $total = ($request->nilai_teknis * 0.6) + ($request->nilai_harga * 0.4);

        EvaluasiPenawaran::updateOrCreate(
            ['penawaran_id' => $penawaran->id],
            [
                'tender_id' => $penawaran->tender_id,
                'vendor_id' => $penawaran->vendor_id,
                'nilai_teknis' => $request->nilai_teknis,
                'nilai_harga' => $request->nilai_harga,
                'total_nilai' => $total,
                'catatan_admin' => $request->catatan_admin,
            ]
        );

        // ✅ Ubah status jadi diterima
        $penawaran->update(['status' => 'diterima']);

        // ✅ Cek apakah hanya satu penawaran yang diterima untuk tender ini
        $penawaranDiterima = Penawaran::where('tender_id', $penawaran->tender_id)
            ->where('status', 'diterima')
            ->get();

        if ($penawaranDiterima->count() === 1) {
            $penawaranDiterima->first()->update(['status' => 'menang']);

            $penawaran->tender?->update([
                'status' => 'ditutup',
                'is_archived' => true,
            ]);
        }

        return redirect()->route('admin.evaluasi.index', ['tender_id' => $penawaran->tender_id])
            ->with('success', 'Evaluasi berbobot berhasil disimpan.');
    }


    public function create($id)
    {
        $penawaran = Penawaran::with(['vendor', 'tender'])->findOrFail($id);
        $evaluasi = EvaluasiPenawaran::where('penawaran_id', $id)->first();

        return view('admin.evaluasi.form', compact('penawaran', 'evaluasi'));
    }

    public function exportPerTenderPdf($tenderId)
    {
        $penawarans = Penawaran::with('vendor', 'tender', 'evaluasi')
            ->where('tender_id', $tenderId)
            ->get();

        if ($penawarans->isEmpty()) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $pdf = Pdf::loadView('admin.evaluasi.pdf', compact('penawarans'));
        return $pdf->download('evaluasi_tender_' . $tenderId . '.pdf');
    }

    public function setMenang($id)
    {
        $e = EvaluasiPenawaran::with(['tender', 'penawaran'])->findOrFail($id);

        // ❌ Jika sudah ada penawaran yang menang, tidak bisa diganti
        $sudahAdaPemenang = Penawaran::where('tender_id', $e->tender_id)
            ->where('status', 'menang')
            ->exists();

        if ($sudahAdaPemenang) {
            return back()->with('error', 'Pemenang sudah ditetapkan. Tidak bisa diganti.');
        }

        // ✅ Pastikan penawaran ini memang diterima dulu sebelum bisa jadi pemenang
        if ($e->penawaran->status !== 'diterima') {
            return back()->with('error', 'Hanya peserta yang telah diterima yang bisa dijadikan pemenang.');
        }

        $e->penawaran->update(['status' => 'menang']);

        $e->tender?->update([
            'status' => 'ditutup',
            'is_archived' => true,
        ]);

        return back()->with('success', 'Pemenang berhasil ditetapkan dan tender ditutup.');
    }

}
