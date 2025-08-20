@extends('layouts.admin.admin')

@section('title', 'Edit Tender')

@section('content')

<style>
    body {
        background-color: #f4f6f8;
        font-family: 'Segoe UI', sans-serif;
    }

    .container {
        max-width: 720px;
        margin: 0 auto;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    h2 {
        font-weight: 700;
        margin-bottom: 20px;
        color: #2c3e50;
    }

    .form-label {
        font-weight: 600;
        color: #34495e;
        margin-bottom: 6px;
        display: block;
    }

    .form-control,
    .form-control-file,
    .form-control-plaintext,
    select,
    textarea {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1px solid #dcdfe3;
        background-color: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-size: 15px;
    }

    .form-control:focus,
    select:focus,
    textarea:focus {
        border-color: #3ca6a6;
        box-shadow: 0 0 0 3px rgba(60, 166, 166, 0.15);
        outline: none;
    }

    .form-control-plaintext {
        background-color: #f1f3f5;
        border: 1px solid #e1e4e8;
    }

    .btn-action {
        padding: 10px 18px;
        font-weight: 600;
        font-size: 15px;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.2s ease;
        display: inline-block;
    }

    .btn-success {
        background-color: #28a745;
        color: white;
        border: none;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-delete {
        background-color: #e74c3c;
        color: white;
        border: none;
    }

    .btn-delete:hover {
        background-color: #c0392b;
    }

    .text-danger {
        font-size: 0.875em;
        color: #e74c3c;
    }

    small.text-muted {
        display: block;
        margin-top: 5px;
        font-size: 0.85em;
        color: #888;
    }

    .mb-3 {
        margin-bottom: 20px;
    }

    .btn-group {
        margin-top: 30px;
    }
</style>

<div class="container py-4">
    <h2 class="mb-4">✏️ Edit Tender</h2>

    <form action="{{ route('admin.tender.update', $tender->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateDate()">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label"><strong>Kode Tender</strong></label>
            <p class="form-control-plaintext">{{ $tender->kode_tender }}</p>
            <input type="hidden" name="kode_tender" value="{{ $tender->kode_tender }}">
        </div>

        @if ($tender->pengajuan)
        <div class="mb-3">
            <label class="form-label"><strong>Pengajuan Terkait:</strong></label>
            <p class="form-control-plaintext">
                [{{ $tender->pengajuan->kode_pengadaan }}] {{ $tender->pengajuan->nama_barang }} - {{ $tender->pengajuan->divisi }}
            </p>
        </div>
        @endif

        <div class="mb-3">
            <label for="nama" class="form-label"><strong>Nama Tender</strong></label>
            <input type="text" class="form-control" value="{{ $tender->nama }}" readonly>
            <input type="hidden" name="nama" value="{{ $tender->nama }}">
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label"><strong>Kategori</strong></label>
            <select id="kategori" class="form-control" disabled>
                <option value="Barang" {{ $tender->kategori == 'Barang' ? 'selected' : '' }}>Barang</option>
                <option value="Jasa" {{ $tender->kategori == 'Jasa' ? 'selected' : '' }}>Jasa</option>
            </select>
            <input type="hidden" name="kategori" value="{{ $tender->kategori }}">
        </div>

        <div class="mb-3">
            <label for="divisi_peminta" class="form-label"><strong>Divisi Peminta</strong></label>
            <input type="text" class="form-control" value="{{ $tender->divisi_peminta }}" readonly>
            <input type="hidden" name="divisi_peminta" value="{{ $tender->divisi_peminta }}">
        </div>

        <div class="mb-3">
            <label for="nilai_estimasi" class="form-label"><strong>Nilai Estimasi (Rp):</strong></label>
            <input type="number" id="nilai_estimasi" name="nilai_estimasi" required class="form-control"
                value="{{ old('nilai_estimasi', $tender->nilai_estimasi) }}"
                min="1" step="10000" placeholder="Masukkan perkiraan total biaya">
            @error('nilai_estimasi')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            <small class="text-muted">Gunakan tombol panah untuk naik/turun kelipatan 10.000.</small>
        </div>

        <div class="mb-3">
            <label for="batas_akhir" class="form-label"><strong>Batas Akhir Tender</strong></label>
            <input type="date" id="batas_akhir" name="batas_akhir" class="form-control"
                value="{{ old('batas_akhir', $tender->batas_akhir ? \Carbon\Carbon::parse($tender->batas_akhir)->format('Y-m-d') : '') }}"
                required
                min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
            @error('batas_akhir')<div class="text-danger mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label"><strong>Deskripsi</strong></label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $tender->deskripsi) }}</textarea>
            @error('deskripsi')<div class="text-danger mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label"><strong>Status Tender</strong></label>
            <select name="status" id="status" class="form-control" required>
                <option value="draft" {{ old('status', $tender->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="dibuka" {{ old('status', $tender->status) == 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                <option value="ditutup" {{ old('status', $tender->status) == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                <option value="arsip" {{ old('status', $tender->status) == 'arsip' ? 'selected' : '' }}>Arsip</option>
            </select>
            @error('status')<div class="text-danger mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="dokumen_pendukung" class="form-label"><strong>Dokumen Pendukung (PDF, DOCX, XLSX)</strong></label><br>
            @if ($tender->dokumen_pendukung)
                <a href="{{ asset('storage/' . $tender->dokumen_pendukung) }}" target="_blank">📎 Lihat Dokumen Lama</a><br><br>
            @endif
            <input type="file" id="dokumen_pendukung" name="dokumen_pendukung" class="form-control-file">
            @error('dokumen_pendukung')<div class="text-danger mt-1">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-action btn-success">Simpan Perubahan</button>
        <a href="{{ route('admin.tender.index') }}" class="btn-action btn-delete">Batal</a>
    </form>
</div>

@endsection

@push('scripts')
<script>
    function validateDate() {
        const inputEl = document.getElementById('batas_akhir');
        if (!inputEl) return true;
        const inputDate = new Date(inputEl.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (inputDate < today) {
            alert('Tanggal batas akhir tidak boleh kurang dari hari ini!');
            return false;
        }
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('batas_akhir');
        if (input) {
            const now = new Date();
            const offset = now.getTimezoneOffset();
            const local = new Date(now.getTime() - offset * 60000);
            input.min = local.toISOString().slice(0, 10);
        }
    });
</script>
@endpush
