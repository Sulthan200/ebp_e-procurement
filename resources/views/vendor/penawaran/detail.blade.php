@extends('layouts.vendor.vendor')

@section('title', 'Detail Penawaran')

@section('content')
<div class="container mt-4">
    <h2>📄 Detail Penawaran Anda</h2>

    <p><strong>Kode Penawaran:</strong> {{ $penawaran->kode_penawaran }}</p>
    <p><strong>Nama Tender:</strong> {{ $penawaran->tender->nama }}</p>
    <p><strong>Deskripsi:</strong> {{ $penawaran->tender->deskripsi }}</p>
    <p><strong>Batas Akhir Tender:</strong> {{ \Carbon\Carbon::parse($penawaran->tender->batas_akhir)->translatedFormat('d F Y') }}</p>

    <p><strong>Status Penawaran:</strong>
        @if($penawaran->status == 'pending')
            <span class="badge bg-warning text-dark">⌛ Menunggu</span>
        @elseif($penawaran->status == 'diterima')
            <span class="badge bg-success">✅ Diterima</span>
        @elseif($penawaran->status == 'menang')
            <span class="badge bg-success">✅ menang</span>
        @else
            <span class="badge bg-danger">❌ Ditolak</span>
        @endif
    </p>

    <hr>

    <h5>📎 Dokumen Penawaran</h5>
    <ul class="list-unstyled">
        <li class="mb-2">
            📂 <strong>Administrasi:</strong>
            <a href="{{ asset('storage/' . $penawaran->dokumen_administrasi) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                🔍 Lihat Dokumen
            </a>
        </li>
        <li class="mb-2">
            📂 <strong>Teknis:</strong>
            <a href="{{ asset('storage/' . $penawaran->dokumen_teknis) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                🔍 Lihat Dokumen
            </a>
        </li>
        <li class="mb-2">
            📂 <strong>Harga:</strong>
            <a href="{{ asset('storage/' . $penawaran->dokumen_harga) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                🔍 Lihat Dokumen
            </a>
        </li>
    </ul>

    <hr>

    <h5>📊 Hasil Evaluasi Penawaran</h5>
    @if($penawaran->status === 'pending')
        <div class="alert alert-warning">⏳ Penawaran Anda masih dalam tahap evaluasi.</div>
    @else
        <ul>
            <li><strong>Nilai Teknis:</strong> {{ $penawaran->nilai_teknis ?? '-' }}</li>
            <li><strong>Nilai Harga:</strong> {{ $penawaran->nilai_harga ?? '-' }}</li>
            <li><strong>Total Nilai:</strong> {{ $penawaran->total_nilai ?? '-' }}</li>
            <li><strong>Status Akhir:</strong>
                @if($penawaran->status === 'diterima')
                    <span class="badge bg-success">DITERIMA</span>
                @elseif($penawaran->status === 'ditolak')
                    <span class="badge bg-danger">DITOLAK</span>
                @endif
            </li>
            @if($penawaran->catatan)
                <li><strong>Catatan Evaluator:</strong> <br>{{ $penawaran->catatan }}</li>
            @endif
        </ul>
    @endif

    <a href="{{ route('vendor.penawaran.index') }}" class="btn btn-secondary mt-4">← Kembali ke Daftar Penawaran</a>
</div>
@endsection
