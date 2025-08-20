@extends('layouts.admin.admin')

@section('title', 'Detail Penawaran')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        color: #333;
    }

    .container {
        padding: 0 24px;
    }

    .section {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 24px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .header-bar {
        background: #fff;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ddd;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 24px;
    }

    .header-bar h2 {
        margin: 0;
        font-size: 22px;
    }

    .btn-back {
        text-decoration: none;
        color: #555;
        background: #eee;
        padding: 8px 14px;
        border-radius: 5px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: #ddd;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    .form-control, .form-select, textarea {
        width: 100%;
        padding: 10px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        outline: none;
        border-color: #999;
    }

    .btn-submit {
        background-color: #28a745;
        color: white;
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-submit:hover {
        background-color: #218838;
    }

    .text-danger {
        color: #d93025;
        font-size: 14px;
        margin-top: 4px;
    }

    ul.dokumen-list {
        list-style: none;
        padding-left: 0;
    }

    ul.dokumen-list li {
        margin-bottom: 6px;
    }

    .alert-warning {
        padding: 12px;
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        border-radius: 6px;
        color: #856404;
        margin-top: 20px;
    }
</style>

<div class="header-bar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="font-size: 24px;">🔍</div>
        <div>
            <h2>Detail Penawaran</h2>
            <p style="margin: 0; color: #666;">Lihat dan nilai dokumen penawaran vendor.</p>
        </div>
    </div>
    <a href="{{ route('admin.penawaran.index') }}" class="btn-back">← Kembali</a>
</div>

<div class="container">

    {{-- Info Tender --}}
    <div class="section">
        <h4>📝 Tender</h4>
        <p><strong>Nama:</strong> {{ $penawaran->tender->nama }}</p>
        <p><strong>Kode:</strong> {{ $penawaran->tender->kode_tender }}</p>
        <p><strong>Kategori:</strong> {{ $penawaran->tender->kategori }}</p>
    </div>

    {{-- Info Vendor --}}
    <div class="section">
        <h4>🏢 Vendor</h4>
        <p><strong>Nama:</strong> {{ $penawaran->vendor->company_name }}</p>
        <p><strong>Email:</strong> {{ $penawaran->vendor->email }}</p>
        <p><strong>Kategori:</strong> {{ $penawaran->vendor->category }}</p>
    </div>

    {{-- Dokumen --}}
    <div class="section">
        <h4>📄 Dokumen Penawaran</h4>
        <ul class="dokumen-list">
            @if ($penawaran->dokumen_administrasi)
                <li>📎 <a href="{{ asset('storage/' . $penawaran->dokumen_administrasi) }}" target="_blank">Dokumen Administrasi</a></li>
            @endif
            @if ($penawaran->dokumen_teknis)
                <li>📎 <a href="{{ asset('storage/' . $penawaran->dokumen_teknis) }}" target="_blank">Dokumen Teknis</a></li>
            @endif
            @if ($penawaran->dokumen_harga)
                <li>📎 <a href="{{ asset('storage/' . $penawaran->dokumen_harga) }}" target="_blank">Dokumen Harga</a></li>
            @endif
        </ul>
    </div>
</div>
@endsection