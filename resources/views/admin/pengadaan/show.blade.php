@extends('layouts.admin.admin')

@section('title', 'Detail Pengadaan')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f0f2f5;
        color: #333;
    }

    h2 {
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 30px;
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .detail-table th,
    .detail-table td {
        padding: 12px 16px;
        border: 1px solid #ccc;
    }

    .detail-table th {
        background-color: #f5f5f5;
        text-align: left;
        width: 30%;
        font-weight: 600;
    }

    .detail-table td {
        background-color: #fff;
        text-align: left;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        font-size: 0.9rem;
        background-color: #6c757d;
        color: white;
        border-radius: 6px;
        text-transform: capitalize;
    }

    .btn-kembali {
        display: inline-block;
        background-color: #6c757d;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .btn-kembali:hover {
        background-color: #5a6268;
    }
</style>

<div class="container">
    <h2>📝 Detail Pengadaan Barang</h2>

    <table class="detail-table">
        <tr><th>Kode</th><td>{{ $item->kode_pengadaan }}</td></tr>
        <tr><th>Nama Barang</th><td>{{ $item->nama_barang }}</td></tr>
        <tr><th>Spesifikasi</th><td>{{ $item->spesifikasi }}</td></tr>
        <tr><th>Kuantitas</th><td>{{ $item->kuantitas }}</td></tr>
        <tr><th>Divisi</th><td>{{ $item->divisi }}</td></tr>
        <tr><th>Status</th><td><span class="badge">{{ $item->status_admin }}</span></td></tr>
    </table>

    <a href="{{ route('admin.kelola-pengadaan') }}" class="btn-kembali">← Kembali ke Daftar</a>
</div>
@endsection
