@extends('layouts.admin.admin')

@section('title', 'Histori Penawaran Harga')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📊</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Histori Penawaran Harga</h2>
            <p class="text-muted mb-0">Riwayat penawaran harga dari vendor yang mengikuti tender</p>
        </div>
    </div>
    <a href="{{ route('admin.penawaran.index') }}" class="btn btn-kembali" style="padding: 8px 16px; font-weight: 600; border-radius: 6px;">
        ← Kembali
    </a>
</div>

<div class="container py-4">
    @if($penawarans->isEmpty())
        <div class="alert alert-warning">Belum ada penawaran yang masuk untuk tender ini.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Vendor</th>
                    <th>Nilai Harga</th>
                    <th>Nilai Teknis</th>
                    <th>Total Nilai</th>
                    <th>Status</th>
                    <th>Waktu Submit</th>
                    <th>Dokumen</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penawarans as $loopIndex => $p)
                <tr>
                    <td>{{ $loopIndex + 1 }}</td>
                    <td>{{ $p->vendor->company_name ?? '-' }}</td>
                    <td>Rp {{ number_format($p->nilai_harga, 0, ',', '.') }}</td>
                    <td>{{ $p->nilai_teknis ?? '-' }}</td>
                    <td>{{ $p->total_nilai ?? '-' }}</td>
                    <td>
                        @php
                            $badge = match($p->status) {
                                'diterima' => 'success',
                                'ditolak' => 'danger',
                                'pending' => 'secondary',
                                default => 'light'
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td>{{ $p->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        @if($p->dokumen_harga)
                            <a href="{{ asset('storage/'.$p->dokumen_harga) }}" target="_blank">📎 Lihat</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
