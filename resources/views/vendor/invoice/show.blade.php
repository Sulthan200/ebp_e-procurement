@extends('layouts.vendor.vendor')

@section('title', 'Detail Invoice')

@section('content')
<div class="container py-4">
    <h2>📄 Detail Invoice</h2>

    <p><strong>Kode Invoice:</strong> {{ $invoice->kode_invoice }}</p>
    <p><strong>Vendor:</strong> {{ $invoice->purchaseOrder->penawaran->vendor->company_name ?? '-' }}</p>
    <p><strong>PO Terkait:</strong> {{ $invoice->purchaseOrder->kode_po }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
    <p><strong>Tanggal Invoice:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d M Y') }}</p>
    <p><strong>Status:</strong> <span class="badge bg-secondary">{{ ucfirst($invoice->status) }}</span></p>

    <a href="{{ route('vendor.invoice.index') }}" class="btn-action btn-delete mt-3">← Kembali</a>
</div>
@endsection
