@extends('layouts.admin.admin')

@section('title', 'Terbitkan Purchase Order')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📦</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Terbitkan Purchase Order</h2>
            <p class="text-muted mb-0">Daftar penawaran yang siap diterbitkan PO-nya.</p>
        </div>
    </div>
</div>

<div class="container py-4">
    @if ($penawarans->isEmpty())
    <div style="background-color: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; color: #856404;">
        Belum ada penawaran yang bisa diterbitkan PO.
    </div>
    @else
    <table id="tabel-vendor" class="table table-striped table-bordered" style="width: 100%;">
        <thead class="bg-light">
            <tr>
                <th>No</th>
                <th>Nama Tender</th>
                <th>Vendor</th>
                <th>Total Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penawarans as $penawaran)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $penawaran->tender->nama ?? '-' }}</td>
                <td>{{ $penawaran->vendor->company_name ?? '-' }}</td>
                <td>Rp {{ number_format($penawaran->total_nilai ?? 0, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('admin.po.create', $penawaran->id) }}" class="btn btn-primary btn-action">
                        ➕ Terbitkan PO
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection