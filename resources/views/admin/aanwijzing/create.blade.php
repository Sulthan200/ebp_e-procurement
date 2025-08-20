@extends('layouts.admin.admin')

@section('title', 'Buat Aanwijzing')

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

    .container {
        background-color: #ffffff;
        padding: 24px;
        margin: 0 16px 32px;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
        display: block;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        margin-bottom: 12px;
        background-color: #fff;
        transition: border-color 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: #66b1bc;
        box-shadow: 0 0 0 2px rgba(102, 177, 188, 0.25);
    }

    textarea.form-control {
        resize: vertical;
    }

    .text-danger {
        color: #dc3545;
        font-size: 13px;
        margin-top: -8px;
        margin-bottom: 8px;
    }

    .alert {
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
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

    .btn-action,
    .btn-success {
        padding: 10px 18px;
        font-weight: 600;
        font-size: 14px;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        display: inline-block;
        text-align: center;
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
        background-color: #dc3545;
        color: white;
        border: none;
    }

    .btn-delete:hover {
        background-color: #c82333;
    }

    .d-flex {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">➕📅</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Buat Aanwijzing</h2>
            <p class="text-muted mb-0">Jadwalkan rapat penjelasan untuk tender</p>
        </div>
    </div>
</div>

<div class="container">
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

    <form action="{{ route('admin.aanwijzing.store') }}" method="POST">
        @csrf

        <label for="tender_id" class="form-label">Pilih Tender</label>
        <select name="tender_id" id="tender_id" class="form-select" required>
            <option value="">-- Pilih Tender --</option>
            @foreach($tenders as $t)
                <option value="{{ $t->id }}" {{ old('tender_id') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama }} ({{ $t->kode_tender }})
                </option>
            @endforeach
        </select>
        @error('tender_id')<div class="text-danger">{{ $message }}</div>@enderror

        <label for="tanggal" class="form-label">Tanggal & Waktu Aanwijzing</label>
        <input type="datetime-local" name="tanggal" id="tanggal" class="form-control"
            value="{{ old('tanggal') }}"
            required
            min="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}">
        @error('tanggal')<div class="text-danger">{{ $message }}</div>@enderror

        <label for="tempat" class="form-label">Tempat / Link</label>
        <input type="text" name="tempat" id="tempat" class="form-control"
            value="{{ old('tempat') }}"
            placeholder="Lokasi fisik atau URL meeting" required>
        @error('tempat')<div class="text-danger">{{ $message }}</div>@enderror

        <label for="catatan" class="form-label">Catatan (opsional)</label>
        <textarea name="catatan" id="catatan" class="form-control" rows="3"
            placeholder="Informasi tambahan...">{{ old('catatan') }}</textarea>
        @error('catatan')<div class="text-danger">{{ $message }}</div>@enderror

        <div class="d-flex">
            <button type="submit" class="btn-success">Simpan Aanwijzing</button>
            <a href="{{ route('admin.aanwijzing.index') }}" class="btn-action btn-delete">Batal</a>
        </div>
    </form>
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
            input.min = local.toISOString().slice(0, 16);
        }
    });
</script>
@endpush
