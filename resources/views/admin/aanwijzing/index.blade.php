@extends('layouts.admin.admin')

@section('title', 'Daftar Aanwijzing')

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

    .btn-success {
        background-color: #28a745;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .container {
        background-color: #ffffff;
        padding: 24px;
        margin: 0 16px 32px;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }

    thead {
        background-color: #f1f3f5;
    }

    th, td {
        padding: 12px;
        border: 1px solid #dee2e6;
        text-align: center;
        font-size: 14px;
    }

    .badge {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        color: white;
        font-weight: 600;
        display: inline-block;
    }

    .bg-success {
        background-color: #28a745;
    }

    .bg-secondary {
        background-color: #6c757d;
    }

    .btn-action {
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
        color: white;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-detail {
        background-color: #3498db;
    }

    .btn-edit {
        background-color: #f39c12;
    }

    .btn-delete {
        background-color: #e74c3c;
        border: none;
    }

    .btn-action:hover {
        opacity: 0.85;
    }

    .alert {
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 15px;
        border-radius: 6px;
        color: #856404;
        font-size: 14px;
        margin-top: 16px;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">📅</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Daftar Aanwijzing</h2>
            <p class="text-muted mb-0">Berikut daftar rapat penjelasan tender (aanwijzing) yang telah dijadwalkan:</p>
        </div>
    </div>
    <a href="{{ route('admin.aanwijzing.create') }}" class="btn-success">
        + Buat Aanwijzing
    </a>
</div>

<div class="container">
    @if ($aanwijzings->isEmpty())
        <div class="alert">
            Belum ada data aanwijzing.
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Tender</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi/Link</th>
                    <th>Status</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($aanwijzings as $loopIndex => $item)
                <tr>
                    <td>{{ $loopIndex + 1 }}</td>
                    <td>{{ $item->tender->kode_tender }}</td>
                    <td>{{ $item->tender->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('H:i') }}</td>
                    <td>{{ $item->tempat ?: '-' }}</td>
                    <td>
                        @php
                            $status = \Carbon\Carbon::now()->lt($item->tanggal) ? 'Belum Berlangsung' : 'Selesai';
                        @endphp
                        <span class="badge {{ $status === 'Selesai' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $status }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <a href="{{ route('admin.aanwijzing.show', $item->id) }}" class="btn-action btn-detail">🔍</a>
                            <a href="{{ route('admin.aanwijzing.edit', $item->id) }}" class="btn-action btn-edit">✏️</a>
                            <form action="{{ route('admin.aanwijzing.destroy', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">🗑️</button>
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
