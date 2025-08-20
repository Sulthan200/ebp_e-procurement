<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('purchaseOrder.penawaran.vendor')->latest()->get();
        return view('admin.invoice.index', compact('invoices'));
    }

    public function show($id)
    {
        $invoice = Invoice::with('purchaseOrder.penawaran.vendor')->findOrFail($id);
        return view('admin.invoice.show', compact('invoice'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $invoice = Invoice::findOrFail($id);
        $invoice->status = $request->status;
        $invoice->keterangan_admin = $request->keterangan_admin;
        $invoice->tanggal_verifikasi = now();
        $invoice->save();

        return redirect()->route('admin.invoice.index')->with('success', 'Status invoice berhasil diperbarui.');
    }

    public function setStatus($id, $status)
    {
        $invoice = Invoice::findOrFail($id);

        if (!in_array($status, ['dibayar', 'dibatalkan'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        if ($invoice->status !== 'menunggu') {
            return back()->with('error', 'Status hanya bisa diubah dari kondisi menunggu.');
        }

        $invoice->update(['status' => $status]);

        return back()->with('success', 'Status invoice berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->back()->with('success', 'Invoice berhasil dihapus.');
    }

    public function exportPdf($id)
    {
        $invoice = Invoice::with('purchaseOrder.penawaran.vendor')->findOrFail($id);

        $pdf = Pdf::loadView('admin.invoice.export_pdf', compact('invoice'))->setPaper('A4', 'portrait');

        return $pdf->download('Invoice_' . $invoice->kode_invoice . '.pdf');
    }
}
