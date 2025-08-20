@extends('layouts.admin.admin')

@section('title', 'Detail Aanwijzing')

@section('content')

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f8;
    }

    #sticky-bar-detail {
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

    .row {
        display: flex;
        margin-bottom: 12px;
    }

    .row div:first-child {
        width: 30%;
        font-weight: 600;
        color: #444;
    }

    .row div:last-child {
        width: 70%;
        color: #222;
    }

    .alert {
        padding: 15px;
        border-radius: 6px;
        font-size: 14px;
        margin-bottom: 16px;
    }

    .alert-success {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .alert-warning {
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        color: #856404;
    }

    .form-select {
        padding: 10px 12px;
        border-radius: 6px;
        border: 1px solid #ced4da;
        font-size: 14px;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        padding: 8px 14px;
        border-radius: 6px;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-action {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-action:hover {
        background-color: #c82333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background-color: #f1f1f1;
    }

    table th, table td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
        font-size: 14px;
    }

    h5 {
        margin-bottom: 16px;
        color: #333;
    }
</style>

<div id="sticky-bar-detail">
    <div class="tender-header">
        <div class="tender-header-icon">ℹ️📅</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Detail Aanwijzing</h2>
            <p class="text-muted mb-0">Informasi lengkap jadwal penjelasan tender</p>
        </div>
    </div>
    <a href="{{ route('admin.aanwijzing.index') }}" class="btn-kembali">← Kembali</a>
</div>

<div class="container">

    {{-- Informasi Detail --}}
    <div class="card">
        <div class="row">
            <div>Kode Aanwijzing:</div>
            <div>{{ $aanwijzing->id }}</div>
        </div>
        <div class="row">
            <div>Tender:</div>
            <div>{{ $aanwijzing->tender->nama }} ({{ $aanwijzing->tender->kode_tender }})</div>
        </div>
        <div class="row">
            <div>Tanggal & Waktu:</div>
            <div>{{ \Carbon\Carbon::parse($aanwijzing->tanggal)->format('d-m-Y H:i') }}</div>
        </div>
        <div class="row">
            <div>Tempat / Link:</div>
            <div>
                @if($aanwijzing->tempat)
                    @if(\Illuminate\Support\Str::startsWith($aanwijzing->tempat, ['http://','https://']))
                        <a href="{{ $aanwijzing->tempat }}" target="_blank">{{ $aanwijzing->tempat }}</a>
                    @else
                        {{ $aanwijzing->tempat }}
                    @endif
                @else
                    -
                @endif
            </div>
        </div>
        <div class="row">
            <div>Catatan:</div>
            <div>{{ $aanwijzing->catatan ?: '-' }}</div>
        </div>
        <div class="row">
            <div>Dibuat pada:</div>
            <div>{{ $aanwijzing->created_at->format('d-m-Y H:i') }}</div>
        </div>
    </div>

    {{-- Form Catat Kehadiran --}}
    <div class="card">
        <h5>Catat Kehadiran Vendor</h5>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('admin.aanwijzing.kehadiran', $aanwijzing->id) }}" method="POST" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            @csrf
            <select name="vendor_id" class="form-select" required style="max-width: 300px;">
                <option value="">-- Pilih Vendor --</option>
                @foreach($vendors as $v)
                    @if(!$aanwijzing->kehadiran->contains('vendor_id', $v->id))
                        <option value="{{ $v->id }}">{{ $v->company_name }}</option>
                    @endif
                @endforeach
            </select>
            <button type="submit" class="btn-success">Catat Hadir</button>
        </form>
    </div>

    {{-- Tabel Kehadiran --}}
    <div class="card">
        <h5>Daftar Kehadiran</h5>
        @if($aanwijzing->kehadiran->isEmpty())
            <div class="alert alert-warning">Belum ada vendor yang tercatat hadir.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Vendor</th>
                        <th>Waktu Konfirmasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aanwijzing->kehadiran as $kh)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kh->vendor->company_name }}</td>
                        <td>{{ $kh->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.aanwijzing.kehadiran', $aanwijzing->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Batalkan kehadiran vendor ini?');"
                                  style="display:inline;">
                                @csrf
                                <input type="hidden" name="vendor_id" value="{{ $kh->vendor_id }}">
                                <input type="hidden" name="_action" value="cancel">
                                <button type="submit" class="btn-action">✖️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
@endpush
