<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Penawaran;
use App\Models\PurchaseOrder;
use App\Models\Vendor\VendorLog;
use App\Mail\PurchaseOrderNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Helpers\CodeGenerator;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $penawarans = Penawaran::with(['tender', 'vendor'])
            ->where('status', 'menang')
            ->doesntHave('purchaseOrder')
            ->get();

        return view('admin.po.index', compact('penawarans'));
    }

    public function create($id)
    {
        $penawaran = Penawaran::with(['tender', 'vendor'])->findOrFail($id);
        return view('admin.po.create', compact('penawaran'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggal_terbit' => 'required|date',
            'file_po'        => 'required|file|mimes:pdf|max:2048',
            'total'          => 'required|numeric|min:0',
            'deskripsi'      => 'nullable|string',
        ]);

        $penawaran = Penawaran::with(['vendor', 'tender'])->findOrFail($id);

        $kodePo = CodeGenerator::generate('PO', 'purchase_orders', 'kode_po');

        // Simpan file PO langsung ke folder public/po
        $file = $request->file('file_po');
        $filename = 'PO_' . $kodePo . '.' . $file->getClientOriginalExtension();
        $destination = public_path('po');

        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }

        $file->move($destination, $filename);
        $filePath = 'po/' . $filename;

        $po = PurchaseOrder::create([
            'penawaran_id'   => $penawaran->id,
            'kode_po'        => $kodePo,
            'tanggal_terbit' => $request->tanggal_terbit,
            'file_po'        => $filePath,
            'total'          => $request->total,
            'deskripsi'      => $request->deskripsi,
        ]);

        $po->load('penawaran.vendor');

        if ($po->penawaran->vendor && filter_var($po->penawaran->vendor->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($po->penawaran->vendor->email)
                    ->send(new PurchaseOrderNotification($po));
            } catch (\Exception $e) {
                logger()->error("Gagal kirim notifikasi PO ke vendor ID {$po->penawaran->vendor->id}: " . $e->getMessage());
            }
        }

        VendorLog::create([
            'vendor_id' => $penawaran->vendor_id,
            'action' => 'Terbitkan PO',
            'performed_by' => auth()->user()->name ?? 'Admin',
            'description' => "PO {$kodePo} diterbitkan untuk tender {$penawaran->tender->nama}.",
        ]);

        return redirect()->route('admin.po.index')->with('success', 'PO berhasil diterbitkan dan email telah dikirim!');
    }

    public function list(Request $request)
    {
        $query = PurchaseOrder::with(['penawaran.tender', 'penawaran.vendor']);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->whereHas('penawaran.tender', function ($q) use ($keyword) {
                $q->where('nama', 'like', '%' . $keyword . '%');
            })->orWhereHas('penawaran.vendor', function ($q) use ($keyword) {
                $q->where('company_name', 'like', '%' . $keyword . '%');
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_terbit', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_terbit', '<=', $request->end_date);
        }

        $poList = $query->latest()->get();

        return view('admin.po.list', compact('poList'));
    }

    public function edit($id)
    {
        $po = PurchaseOrder::with('penawaran.tender', 'penawaran.vendor')->findOrFail($id);
        return view('admin.po.edit', compact('po'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'file_po' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $po = PurchaseOrder::with('penawaran.vendor')->findOrFail($id);

        if ($request->hasFile('file_po')) {
            // Hapus file lama jika ada
            if ($po->file_po && file_exists(public_path($po->file_po))) {
                unlink(public_path($po->file_po));
            }

            $file = $request->file('file_po');
            $filename = 'PO_' . $po->kode_po . '.' . $file->getClientOriginalExtension();
            $destination = public_path('po');

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $file->move($destination, $filename);
            $po->file_po = 'po/' . $filename;
        }

        $po->save();

        VendorLog::create([
            'vendor_id' => $po->penawaran->vendor_id,
            'action' => 'Edit PO',
            'performed_by' => auth()->user()->name ?? 'Admin',
            'description' => "PO {$po->kode_po} diperbarui oleh admin.",
        ]);

        return redirect()->route('admin.po.list')->with('success', 'PO berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $po = PurchaseOrder::with('penawaran.vendor')->findOrFail($id);

        VendorLog::create([
            'vendor_id' => $po->penawaran->vendor_id,
            'action' => 'Hapus PO',
            'performed_by' => auth()->user()->name ?? 'Admin',
            'description' => "PO {$po->kode_po} dihapus oleh admin.",
        ]);

        if ($po->file_po && file_exists(public_path($po->file_po))) {
            unlink(public_path($po->file_po));
        }

        $po->delete();

        return redirect()->route('admin.po.list')->with('success', 'PO berhasil dihapus.');
    }

    public function exportPdf()
    {
        $poList = PurchaseOrder::with(['penawaran.tender', 'penawaran.vendor'])->latest()->get();

        $pdf = Pdf::loadView('admin.po.export_pdf', compact('poList'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('daftar-purchase-order.pdf');
    }

    public function exportDetailPdf($id)
    {
        $po = PurchaseOrder::with(['penawaran.tender', 'penawaran.vendor'])->findOrFail($id);

        $pdf = Pdf::loadView('admin.po.pdf_detail', compact('po'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('PO_' . $po->kode_po . '.pdf');
    }
}
