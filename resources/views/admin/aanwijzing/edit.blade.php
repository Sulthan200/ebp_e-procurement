@extends('layouts.admin.admin')

@section('title', 'Edit Aanwijzing')

@section('content')

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f8;
    }

    #sticky-bar {
        background-color: #ffffff;
        border-bottom: 1px solid #dee2e6;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 8px 8px 0 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
        margin: 16px;
    }

    .tender-header {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tender-header-icon {
        font-size: 28px;
    }

    .tender-header-text h2 {
        margin-bottom: 4px;
        color: #333;
    }

    .tender-header-text p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .btn-kembali {
        background-color: #6c757d;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        padding: 8px 16px;
    }

    .btn-kembali:hover {
        background-color: #5a6268;
    }

    .container {
        margin: 0 16px 32px;
    }

    .card {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-bottom: 24px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #ced4da;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #66b1bc;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(102, 177, 188, 0.25);
    }

    .text-danger {
        font-size: 0.875em;
        color: #dc3545;
    }

    .alert {
        padding: 15px;
        border-radius: 6px;
        font-size: 14px;
        margin-bottom: 16px;
    }

    .alert-danger {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .alert-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-action.btn-delete {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-action.btn-delete:hover {
        background-color: #c82333;
    }

    .mb-3 {
        margin-bottom: 16px;
    }

    .d-flex {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">✏️📅</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Edit Aanwijzing</h2>
            <p class="text-muted mb-0">Perbarui jadwal penjelasan tender</p>
        </div>
    </div>
    <a href="{{ route('admin.aanwijzing.index') }}" class="btn-kembali">← Kembali</a>
</div>

<div class="container py-4">

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <form action="{{ route('admin.aanwijzing.update', $aanwijzing->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tender_id" class="form-label">Pilih Tender</label>
                <select name="tender_id" id="tender_id" class="form-select" required>
                    <option value="">-- Pilih Tender --</option>
                    @foreach($tenders as $t)
                        <option value="{{ $t->id }}" {{ old('tender_id', $aanwijzing->tender_id) == $t->id ? 'selected' : '' }}>
                            {{ $t->nama }} ({{ $t->kode_tender }})
                        </option>
                    @endforeach
                </select>
                @error('tender_id')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal & Waktu Aanwijzing</label>
                <input type="datetime-local"
                       name="tanggal"
                       id="tanggal"
                       class="form-control"
                       value="{{ old('tanggal', \Carbon\Carbon::parse($aanwijzing->tanggal)->format('Y-m-d\TH:i')) }}"
                       required
                       min="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}">
                @error('tanggal')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="tempat" class="form-label">Tempat / Link</label>
                <input type="text"
                       name="tempat"
                       id="tempat"
                       class="form-control"
                       value="{{ old('tempat', $aanwijzing->tempat) }}"
                       placeholder="Lokasi fisik atau URL meeting"
                       required>
                @error('tempat')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan (opsional)</label>
                <textarea name="catatan"
                          id="catatan"
                          class="form-control"
                          rows="3"
                          placeholder="Informasi tambahan...">{{ old('catatan', $aanwijzing->catatan) }}</textarea>
                @error('catatan')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex">
                <button type="submit" class="btn-success">Simpan Perubahan</button>
                <a href="{{ route('admin.aanwijzing.index') }}" class="btn-action btn-delete">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tanggal');
    if (input) {
        const now = new Date();
        const offset = now.getTimezoneOffset();
        const local = new Date(now.getTime() - offset * 60000);
        input.min = local.toISOString().slice(0,16);
    }
});
</script>
@endpush
