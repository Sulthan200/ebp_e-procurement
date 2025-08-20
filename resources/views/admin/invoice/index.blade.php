@extends('layouts.admin.admin')

@section('title', 'Daftar Invoice Vendor')

@section('content')
<style>
    .container {
        margin-top: 2rem;
        padding: 1rem;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
        border-radius: 10px;
    }

    h2 {
        margin-bottom: 0.5rem;
        color: #333;
    }

    p {
        color: #666;
        margin-bottom: 1rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
        background-color: white;
    }

    th, td {
        padding: 10px 15px;
        border: 1px solid #ddd;
        text-align: left;
    }

    thead {
        background-color: #eee;
    }

    tbody tr:nth-child(even) {
        background-color: #f5f5f5;
    }

    .badge {
        padding: 5px 10px;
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
        padding: 5px 10px;
        margin-right: 5px;
        font-size: 0.85rem;
        text-decoration: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-sm {
        padding: 4px 8px;
        font-size: 0.8rem;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
    }

    .btn-outline-secondary {
        background-color: transparent;
        border: 1px solid #6c757d;
        color: #6c757d;
    }

    .text-muted {
        color: #6c757d;
    }

    .text-center {
        text-align: center;
    }

    .text-dark {
        color: #343a40;
    }
</style>

<div class="container">
    <h2>📄 Daftar Invoice Vendor</h2>
    <p class="text-muted">Berikut adalah daftar invoice yang diajukan oleh vendor.</p>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Invoice</th>
                    <th>Vendor</th>
                    <th>Nama Tender</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $i => $invoice)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $invoice->kode_invoice }}</td>
                        <td>{{ $invoice->purchaseOrder->penawaran->vendor->company_name ?? '-' }}</td>
                        <td>{{ $invoice->purchaseOrder->penawaran->tender->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d M Y') }}</td>
                        <td>
                            @if($invoice->status === 'menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($invoice->status === 'dibayar')
                                <span class="badge bg-success">Dibayar</span>
                            @else
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.invoice.show', $invoice->id) }}" class="btn btn-sm btn-primary">👁️ Lihat</a>
                            <a href="{{ route('admin.invoice.export', $invoice->id) }}" class="btn btn-sm btn-outline-secondary">⬇️ PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada invoice dari vendor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
