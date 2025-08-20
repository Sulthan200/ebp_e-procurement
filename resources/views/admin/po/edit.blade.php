@extends('layouts.admin.admin')

@section('title', 'Edit PO')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">✏️</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Edit Purchase Order</h2>
            <p class="text-muted mb-0">Perbarui file PO jika ada revisi.</p>
        </div>
    </div>
    <a href="{{ route('admin.po.list') }}" class="btn btn-kembali">
        ← Kembali
    </a>
</div>

<div class="container py-4">
    <div class="card p-4">
        <form action="{{ route('admin.po.update', $po->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label"><strong>Nomor PO:</strong></label>
                <p class="form-control-plaintext">{{ $po->kode_po }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Tender:</strong></label>
                <p class="form-control-plaintext">{{ $po->penawaran->tender->nama ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Vendor:</strong></label>
                <p class="form-control-plaintext">{{ $po->penawaran->vendor->company_name ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>File PO Saat Ini:</strong></label><br>
                <a href="{{ asset('storage/' . $po->file_po) }}" target="_blank" class="btn btn-outline-primary btn-sm">📎 Lihat File</a>
            </div>

            <div class="mb-3">
                <label for="file_po" class="form-label"><strong>Ganti File PO (PDF)</strong></label>
                <input type="file" name="file_po" id="file_po" accept="application/pdf" class="form-control">
                @error('file_po')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-success btn-action" onclick="return confirm('Yakin ingin menyimpan perubahan PO?')">
                💾 Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
