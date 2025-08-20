@extends('layouts.admin.admin')

@section('title', 'Kelola Pengadaan')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }

    #sticky-bar {
        background-color: #f1f1f1;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ccc;
    }

    .tender-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .tender-header-icon {
        font-size: 1.6rem;
    }

    .tender-header-text h2 {
        margin: 0;
        font-size: 1.4rem;
        color: #333;
    }

    .tender-header-text p {
        margin: 0;
        font-size: 0.9rem;
        color: #777;
    }

    .container {
        padding: 1.5rem;
    }

    .alert-warning {
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 1rem;
        border-radius: 8px;
        color: #856404;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
        font-size: 0.95rem;
    }

    thead {
        background-color: #f9f9f9;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        display: inline-block;
        text-transform: uppercase;
    }

    .bg-secondary {
        background-color: #e2e3e5;
        color: #383d41;
    }

    .bg-info {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    .btn-action {
        padding: 6px 12px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border: none;
        border-radius: 4px;
        font-size: 0.85rem;
        display: inline-block;
    }

    .btn-action:hover {
        background-color: #0056b3;
    }

    .form-select-sm {
        padding: 5px;
        font-size: 0.85rem;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 100%;
        margin-top: 5px;
    }

    .d-flex {
        display: flex;
    }

    .gap-2 {
        gap: 10px;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">📦</div>
        <div class="tender-header-text">
            <h2>Kelola Pengadaan</h2>
            <p>Berikut daftar pengadaan yang sudah disetujui oleh atasan:</p>
        </div>
    </div>
</div>

<div class="container">
    @if ($pengajuan->isEmpty())
        <div class="alert-warning">
            Belum ada pengajuan pengadaan yang siap diproses oleh admin.
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Spesifikasi</th>
                    <th>Kuantitas</th>
                    <th>Divisi</th>
                    <th>Status Atasan</th>
                    <th>Status Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengajuan as $item)
                <tr>
                    <td>{{ $item->kode_pengadaan }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->spesifikasi }}</td>
                    <td>{{ $item->kuantitas }}</td>
                    <td>{{ $item->divisi }}</td>
                    <td><span class="badge bg-secondary">{{ $item->status_atasan }}</span></td>
                    <td><span class="badge bg-info">{{ $item->status_admin }}</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.pengadaan.show', $item->id) }}" class="btn-action">Detail</a>
                            <form action="{{ route('admin.pengadaan.ubah-status', $item->id) }}" method="POST">
                                @csrf
                                <select name="status_admin" class="form-select-sm" onchange="this.form.submit()">
                                    <option disabled selected>Ubah Status</option>
                                    <option value="draft" {{ $item->status_admin == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="proses" {{ $item->status_admin == 'proses' ? 'selected' : '' }}>Proses</option>
                                    <option value="selesai" {{ $item->status_admin == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
