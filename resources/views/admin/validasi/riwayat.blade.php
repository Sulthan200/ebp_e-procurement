@extends('layouts.admin.admin')

@section('title', 'Riwayat Aktivitas Vendor')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-1">📜 Riwayat Aktivitas Vendor</h2>
            <p class="text-muted mb-0">Berikut daftar tender yang diikuti oleh: <strong>{{ $vendor->company_name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.vendor.detail', $vendor->id) }}" class="btn-custom btn-kembali">← Kembali</a>
            <a href="{{ route('admin.vendor.riwayat.pdf', $vendor->id) }}" class="btn btn-action">🧾 Export PDF</a>
        </div>
    </div>

    @if ($vendor->penawaran->isEmpty())
        <div class="alert alert-warning">
            <strong>⚠️ Tidak ada data:</strong> Vendor belum mengikuti tender apapun.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th>Nama Tender</th>
                        <th>Kategori</th>
                        <th>Batas Akhir</th>
                        <th>Harga Penawaran</th>
                        <th>File Proposal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vendor->penawaran as $index => $penawaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $penawaran->tender->nama ?? '-' }}</td>
                            <td>{{ $penawaran->tender->kategori ?? '-' }}</td>
                            <td>{{ $penawaran->tender->batas_akhir ? \Carbon\Carbon::parse($penawaran->tender->batas_akhir)->format('d-m-Y') : '-' }}</td>
                            <td>Rp {{ number_format($penawaran->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($penawaran->file_penawaran)
                                    <a href="{{ asset('storage/' . $penawaran->file_penawaran) }}" class="btn btn-sm btn-outline-primary" target="_blank">📄 Lihat</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($penawaran->status === 'diterima')
                                    <span class="badge bg-success">✅ Diterima</span>
                                @elseif ($penawaran->status === 'ditolak')
                                    <span class="badge bg-danger">❌ Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">⌛ Belum Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
