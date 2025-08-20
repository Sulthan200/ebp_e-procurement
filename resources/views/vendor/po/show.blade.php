@extends('layouts.vendor.vendor')

@section('content')
<div class="container mt-4">
    <h3>📋 Detail Purchase Order</h3>

    <div class="card p-3">
        <p><strong>Nomor PO:</strong> {{ $po->kode_po }}</p>
        <p><strong>Nama Tender:</strong> {{ $po->penawaran->tender->nama }}</p>
        <p><strong>Tanggal Terbit:</strong> {{ \Carbon\Carbon::parse($po->tanggal_terbit)->translatedFormat('d F Y') }}</p>
        <p><strong>Dokumen PO:</strong>
            @if($po->file_po)
                <a href="{{ asset('storage/' . $po->file_po) }}" class="btn btn-sm btn-primary" target="_blank">
                    📥 Unduh PO
                </a>
            @else
                <span class="text-muted">Belum tersedia</span>
            @endif
        </p>
    </div>

    <div class="d-flex gap-2 mt-3">
        <a href="{{ route('vendor.po.index') }}" class="btn btn-secondary">← Kembali ke Daftar PO</a>

        {{-- ✅ Tombol Export PDF --}}
        <a href="{{ route('vendor.po.detail.pdf', $po->id) }}" class="btn btn-danger" target="_blank">
            🖨️ Export PDF
        </a>
    </div>
</div>
@endsection
