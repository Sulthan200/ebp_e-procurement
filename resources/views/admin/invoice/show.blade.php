@extends('layouts.admin.admin')

@section('title', 'Detail Invoice')

@section('content')
<style>
    .container {
        margin-top: 2rem;
        padding: 2rem;
        background-color: #f9f9f9;
        font-family: 'Segoe UI', sans-serif;
        border-radius: 10px;
    }

    h2 {
        margin-bottom: 1.5rem;
        color: #333;
    }

    .mb-3 p {
        margin: 0.4rem 0;
        color: #444;
    }

    .mb-3 strong {
        color: #222;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }

    .bg-warning {
        background-color: #fff3cd;
        color: #856404;
    }

    .bg-success {
        background-color: #d4edda;
        color: #155724;
    }

    .bg-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .btn {
        display: inline-block;
        padding: 8px 15px;
        font-size: 0.85rem;
        text-decoration: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
        border: none;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: white;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
    }

    .btn-success {
        background-color: #28a745;
        color: white;
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
    }

    .mt-4 {
        margin-top: 2rem;
    }

    .d-flex {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    form {
        display: inline-block;
    }
</style>

<div class="container">
    <h2>🧾 Detail Invoice Vendor</h2>

    <div class="mb-3">
        <p><strong>Kode Invoice:</strong> {{ $invoice->kode_invoice }}</p>
        <p><strong>Vendor:</strong> {{ $invoice->purchaseOrder->penawaran->vendor->company_name ?? '-' }}</p>
        <p><strong>Nama Tender:</strong> {{ $invoice->purchaseOrder->penawaran->tender->nama ?? '-' }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
        <p><strong>Tanggal Invoice:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d M Y') }}</p>
        <p><strong>Status:</strong>
            @if($invoice->status === 'menunggu')
                <span class="badge bg-warning">Menunggu</span>
            @elseif($invoice->status === 'dibayar')
                <span class="badge bg-success">Dibayar</span>
            @else
                <span class="badge bg-danger">Dibatalkan</span>
            @endif
        </p>
    </div>

    <div class="mt-4 d-flex">
        <a href="{{ route('admin.invoice.index') }}" class="btn btn-secondary">← Kembali</a>
        <a href="{{ route('admin.invoice.export', $invoice->id) }}" class="btn btn-primary">🖨️ Cetak PDF</a>

        @if($invoice->status === 'menunggu')
            <form action="{{ route('admin.invoice.setStatus', ['id' => $invoice->id, 'status' => 'dibayar']) }}" method="POST" onsubmit="return confirm('Yakin ingin verifikasi pembayaran invoice ini?')">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success">✔️ Verifikasi Pembayaran</button>
            </form>

            <form action="{{ route('admin.invoice.setStatus', ['id' => $invoice->id, 'status' => 'dibatalkan']) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan invoice ini?')">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger">✖️ Batalkan</button>
            </form>
        @endif
    </div>
</div>
@endsection
