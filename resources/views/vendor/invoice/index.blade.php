@extends('layouts.vendor.vendor')

@section('title', 'Daftar Invoice')

@section('content')
<div class="container py-4">
    <h2>📑 Daftar Invoice</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('vendor.invoice.create') }}" class="btn-action btn-success mb-3">+ Buat Invoice Baru</a>

    <table id="tabel-vendor" class="table table-striped table-bordered" style="width: 100%;">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Vendor</th>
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
                <td>Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                <td>{{ $invoice->tanggal_invoice }}</td>
                <td><span class="badge bg-secondary">{{ ucfirst($invoice->status) }}</span></td>
                <td>
                    <a href="{{ route('vendor.invoice.show', $invoice->id) }}" class="btn btn-action btn-detail">Detail</a>
                    <form method="POST" action="{{ route('vendor.invoice.destroy', $invoice->id) }}" class="d-inline" onsubmit="return confirm('Hapus invoice ini?')">
                        @csrf @method('DELETE')
                        <button class="btn-action btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">Belum ada invoice.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
