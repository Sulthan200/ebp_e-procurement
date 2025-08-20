<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\PurchaseOrder;
use App\Helpers\CodeGenerator;
use Barryvdh\DomPDF\Facade\Pdf;

class VendorInvoiceController extends Controller
{
    public function index()
    {
        $vendor = auth('vendor')->user();

        $invoices = Invoice::with(['purchaseOrder.penawaran.tender'])
            ->whereHas('purchaseOrder.penawaran', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })
            ->latest()
            ->get();

        return view('vendor.invoice.index', compact('invoices'));
    }

    public function create()
    {
        $vendor = auth('vendor')->user();

        $purchaseOrders = PurchaseOrder::with('penawaran')
            ->whereHas('penawaran', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })
            ->doesntHave('invoice')
            ->get();

        return view('vendor.invoice.create', compact('purchaseOrders'));
    }

    public function store(Request $request)
    {
        $vendor = auth('vendor')->user();

        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'total' => 'required|numeric|min:1',
        ]);

        $po = PurchaseOrder::with('penawaran')->findOrFail($request->purchase_order_id);

        // Validasi ulang, hanya PO milik vendor sendiri yang boleh dibuat invoice
        if ($po->penawaran->vendor_id !== $vendor->id) {
            abort(403, 'Akses ditolak');
        }

        $kode = CodeGenerator::generate('INV', 'invoices', 'kode_invoice');

        Invoice::create([
            'kode_invoice' => $kode,
            'purchase_order_id' => $po->id,
            'total' => $request->total,
            'tanggal_invoice' => now(),
            'status' => 'menunggu', // Admin akan memverifikasi
        ]);

        return redirect()->route('vendor.invoice.create')->with('invoice_success', 'Invoice berhasil dikirim ke admin.');
    }

    public function show($id)
    {
        $vendor = auth('vendor')->user();

        $invoice = Invoice::with('purchaseOrder.penawaran.tender')
            ->whereHas('purchaseOrder.penawaran', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })
            ->findOrFail($id);

        return view('vendor.invoice.show', compact('invoice'));
    }

    public function exportPdf($id)
    {
        $vendor = auth('vendor')->user();

        $invoice = Invoice::with('purchaseOrder.penawaran.tender')
            ->whereHas('purchaseOrder.penawaran', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })
            ->findOrFail($id);

        $pdf = Pdf::loadView('vendor.invoice.export_pdf', compact('invoice'))->setPaper('A4', 'portrait');

        return $pdf->download('Invoice_' . $invoice->kode_invoice . '.pdf');
    }
}
