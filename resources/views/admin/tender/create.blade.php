@extends('layouts.admin.admin')

@section('title', 'Tambah Tender Baru')

@section('content')

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        color: #333;
        background-color: #f9f9f9;
    }

    .container {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        max-width: 700px;
        margin: auto;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h2 {
        font-size: 1.6rem;
        color: #333;
        margin-bottom: 1rem;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 0.3rem;
        display: block;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: border-color 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: #007bff;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.1);
    }

    textarea.form-control {
        resize: vertical;
    }

    .text-danger {
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    .text-muted {
        color: #6c757d;
        font-size: 0.85rem;
        margin-top: 4px;
        display: block;
    }

    .btn-action {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 1rem;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 1rem;
        transition: background-color 0.2s ease;
    }

    .btn-action:hover {
        background-color: #218838;
    }

    .mb-3 {
        margin-bottom: 1.2rem;
    }

    .btn-kembali {
        display: inline-block;
        margin-bottom: 20px;
        padding: 8px 16px;
        background-color: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }

    .btn-kembali:hover {
        background-color: #5a6268;
    }
</style>

<div class="container">
    <h2>📄 Tambah Tender Baru</h2>

    <form action="{{ route('admin.tender.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateDate()">
        @csrf

        <div class="mb-3">
            <label class="form-label">Kode Tender:</label>
            <input type="text" class="form-control" value="(Akan digenerate otomatis)" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Pengajuan Terkait:</label>
            <select name="pengajuan_id" class="form-control" required>
                <option value="">-- Pilih Pengajuan --</option>
                @foreach($pengajuans as $pengajuan)
                <option value="{{ $pengajuan->id }}" {{ old('pengajuan_id') == $pengajuan->id ? 'selected' : '' }}>
                    [{{ $pengajuan->kode_pengadaan }}] {{ $pengajuan->nama_barang }} - {{ $pengajuan->divisi }}
                </option>
                @endforeach
            </select>
            @error('pengajuan_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Tender:</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama tender" value="{{ old('nama') }}">
            @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori:</label>
            <select name="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Barang" {{ old('kategori') == 'Barang' ? 'selected' : '' }}>Barang</option>
                <option value="Jasa" {{ old('kategori') == 'Jasa' ? 'selected' : '' }}>Jasa</option>
            </select>
            @error('kategori')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Divisi Peminta:</label>
            <input type="text" name="divisi_peminta" class="form-control" required value="{{ old('divisi_peminta') }}" placeholder="Masukkan divisi peminta">
            @error('divisi_peminta')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai Estimasi (Rp):</label>
            <input type="number" name="nilai_estimasi" class="form-control" required value="{{ old('nilai_estimasi') }}" min="1" step="10000" placeholder="Masukkan perkiraan total biaya">
            <small class="text-muted">Gunakan kelipatan 10.000.</small>
            @error('nilai_estimasi')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Batas Akhir Tender:</label>
            <input type="date" name="batas_akhir" class="form-control" required value="{{ old('batas_akhir') }}" min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
            @error('batas_akhir')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi:</label>
            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Deskripsi singkat tender">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Dokumen Pendukung:</label>
            <input type="file" name="dokumen_pendukung" accept=".pdf,.docx,.xlsx" class="form-control">
            <small class="text-muted">Format: PDF, DOCX, atau XLSX (opsional).</small>
            @error('dokumen_pendukung')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-action">Simpan Tender</button>
        <a href="{{ route('admin.tender.index') }}" class="btn-kembali">← Kembali ke Daftar Tender</a>

    </form>
</div>

@endsection

@push('scripts')
<script>
    function validateDate() {
        const input = document.querySelector('input[name="batas_akhir"]');
        const selected = new Date(input.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (selected < today) {
            alert('Tanggal batas akhir tidak boleh kurang dari hari ini!');
            return false;
        }
        return true;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const input = document.querySelector('input[name="batas_akhir"]');
        const today = new Date().toISOString().split('T')[0];
        input.setAttribute('min', today);
    });
</script>
@endpush
