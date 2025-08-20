@extends('layouts.admin.admin')

@section('title', 'Terbitkan PO')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📤</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Terbitkan Purchase Order</h2>
            <p class="text-muted mb-0">Unggah file PO dan isi detail untuk penawaran vendor.</p>
        </div>
    </div>
    <a href="{{ route('admin.po.index') }}" class="btn btn-kembali">
        ← Kembali
    </a>
</div>

<div class="container py-4">
    <div class="card p-4">
        <form action="{{ route('admin.po.store', $penawaran->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label"><strong>Vendor:</strong></label>
                <p class="form-control-plaintext">{{ $penawaran->vendor->company_name ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Nama Tender:</strong></label>
                <p class="form-control-plaintext">{{ $penawaran->tender->nama ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Terbit</label>
                <input type="date" name="tanggal_terbit" class="form-control" required min="{{ date('Y-m-d') }}">
                @error('tanggal_terbit')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="file_po" class="form-label">Unggah File PO (PDF)</label>
                <input type="file" name="file_po" id="file_po" accept="application/pdf" class="form-control" required>
                @error('file_po')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Total Nilai PO</label>
                <input type="number" name="total" class="form-control" placeholder="Masukkan total PO" required>
                @error('total')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan tambahan jika ada..."></textarea>
                @error('deskripsi')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-action btn-success">📤 Terbitkan PO</button>
        </form>
    </div>
</div>
@endsection
