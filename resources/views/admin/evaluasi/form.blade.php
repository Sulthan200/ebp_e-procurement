@extends('layouts.admin.admin')

@section('title', 'Evaluasi Penawaran')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        color: #333;
    }
    .container {
        padding: 24px;
    }
    h2 {
        font-size: 22px;
        margin-bottom: 8px;
        font-weight: bold;
    }
    .alert-success, .alert-danger {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 16px;
        border: 1px solid transparent;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-color: #c3e6cb;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-color: #f5c6cb;
    }
    .form-group {
        margin-bottom: 16px;
    }
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .form-control, textarea {
        width: 100%;
        padding: 10px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }
    .btn-action {
        padding: 10px 16px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        margin-right: 10px;
    }
    .btn-success { background-color: #28a745; color: white; }
    .btn-success:hover { background-color: #218838; }
    .btn-delete { background-color: #6c757d; color: white; }
    .btn-delete:hover { background-color: #5a6268; }
</style>

<div class="container">
    <h2>📝 Form Evaluasi Penawaran</h2>
    <p>Evaluasi untuk Vendor <strong>{{ $penawaran->vendor->company_name }}</strong> pada tender <strong>{{ $penawaran->tender->nama }}</strong></p>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluasi.update', $penawaran->id) }}" method="POST">
    @method('PUT')

        @csrf

        <div class="form-group">
            <label class="form-label">Nilai Teknis (0 - 100)</label>
            <input type="number" name="nilai_teknis" class="form-control" min="0" max="100" step="0.01" required value="{{ old('nilai_teknis') }}">
        </div>

        <div class="form-group">
            <label class="form-label">Nilai Harga (0 - 100)</label>
            <input type="number" name="nilai_harga" class="form-control" min="0" max="100" step="0.01" required value="{{ old('nilai_harga') }}">
        </div>

        <div class="form-group">
            <label class="form-label">Catatan</label>
            <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Opsional...">{{ old('catatan_admin') }}</textarea>
        </div>

        <button type="submit" class="btn-action btn-success">💾 Simpan Evaluasi</button>
        <a href="{{ route('admin.penawaran.index', ['tenderId' => $penawaran->tender_id]) }}" class="btn-action btn-delete">← Kembali</a>
    </form>
</div>
@endsection
