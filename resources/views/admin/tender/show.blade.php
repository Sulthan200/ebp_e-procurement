@extends('layouts.admin.admin')

@section('title', 'Detail Tender')

@section('content')
<div class="container py-4">

    {{-- Sticky Header --}}
    <div id="sticky-bar-detail" class="d-flex justify-content-between align-items-center px-4 py-3">
        <div class="tender-header d-flex align-items-center gap-3">
            <div class="tender-header-icon">📄</div>
            <div class="tender-header-text">
                <h2 class="mb-0">Detail Tender</h2>
                <p class="text-muted mb-0">Informasi lengkap mengenai tender yang dipilih</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tender.index') }}" class="btn-back-tender">← Kembali ke Daftar</a>
            <a href="{{ route('admin.tender.edit', $tender->id) }}" class="btn-edit-tender">✏️ Edit Tender</a>
            <a href="{{ route('admin.penawaran.histori', $tender->id) }}"
                class="btn btn-action"
                style="font-weight: 600; padding: 8px 16px; border-radius: 6px;">
                📄 Lihat Histori Penawaran
            </a>
        </div>

    </div>

    {{-- Konten Detail Tender --}}
    <div class="card-tender">
        <div class="row mb-3">
            <div class="col-md-6"><strong>Kode Tender:</strong></div>
            <div class="col-md-6">{{ $tender->kode_tender }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Nama Tender:</strong></div>
            <div class="col-md-6">{{ $tender->nama }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Kategori:</strong></div>
            <div class="col-md-6">{{ $tender->kategori }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Divisi Peminta:</strong></div>
            <div class="col-md-6">{{ $tender->divisi_peminta }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Nilai Estimasi:</strong></div>
            <div class="col-md-6">Rp{{ number_format($tender->nilai_estimasi, 0, ',', '.') }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Status:</strong></div>
            <div class="col-md-6">{{ ucfirst($tender->status) }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Batas Akhir:</strong></div>
            <div class="col-md-6">{{ \Carbon\Carbon::parse($tender->batas_akhir)->format('d-m-Y') }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Pengajuan Terkait:</strong></div>
            <div class="col-md-6">
                @if ($tender->pengajuan)
                [{{ $tender->pengajuan->kode_pengadaan }}] {{ $tender->pengajuan->nama_barang }} - {{ $tender->pengajuan->divisi }}
                @else
                <span class="text-muted">Tidak terhubung</span>
                @endif
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Deskripsi:</strong></div>
            <div class="col-md-6">{{ $tender->deskripsi ?: '-' }}</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6"><strong>Dokumen Pendukung:</strong></div>
            <div class="col-md-6">
                @if($tender->dokumen_pendukung)
                <a href="{{ asset('storage/' . $tender->dokumen_pendukung) }}" target="_blank" class="btn-outline-primary">📄 Lihat Dokumen</a>
                @else
                <span class="text-muted">Tidak ada</span>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-md-6"><strong>Dibuat pada:</strong></div>
            <div class="col-md-6">{{ $tender->created_at->format('d-m-Y H:i') }}</div>
        </div>
    </div>

</div>
@endsection