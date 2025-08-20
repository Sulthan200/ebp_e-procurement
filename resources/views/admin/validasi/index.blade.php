@extends('layouts.admin.admin')

@section('title', 'Validasi Vendor')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
    }

    #sticky-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f1f1f1;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #ccc;
    }

    .tender-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .tender-header-icon {
        font-size: 1.5rem;
    }

    .tender-header-text h2 {
        margin: 0;
        font-size: 1.4rem;
        color: #333;
    }

    .tender-header-text p {
        margin: 0;
        color: #777;
        font-size: 0.9rem;
    }

    .container {
        padding: 1.5rem;
    }

    form.d-flex {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    input[type="text"],
    select {
        padding: 6px 10px;
        font-size: 0.9rem;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        padding: 6px 12px;
        font-size: 0.9rem;
        border: none;
        border-radius: 5px;
        background-color: #007bff;
        color: white;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
        font-size: 0.9rem;
    }

    thead {
        background-color: #f2f2f2;
    }

    .badge {
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 0.8rem;
        display: inline-block;
    }

    .bg-success {
        background-color: #d4edda;
        color: #155724;
    }

    .bg-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .bg-secondary {
        background-color: #e2e3e5;
        color: #383d41;
    }

    .btn-action {
        display: inline-block;
        background-color: #17a2b8;
        color: white;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .form-select-sm {
        width: 100%;
        padding: 6px;
        font-size: 0.85rem;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .alert {
        padding: 10px;
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        border-radius: 5px;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">📋</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Validasi Vendor</h2>
            <p class="text-muted mb-0">Berikut daftar vendor yang menunggu validasi:</p>
        </div>
    </div>
</div>

<div class="container">

    <form method="GET" class="d-flex">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email / kategori / username" style="max-width: 260px;">
        <select name="status" onchange="this.form.submit()">
            <option value="">🔽 Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⌛ Menunggu</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
        </select>
        <button type="submit">🔍 Filter</button>
    </form>

    @if ($vendors->isEmpty())
        <div class="alert">
            Tidak ada vendor ditemukan.
        </div>
    @else
        <table id="tabel-vendor">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Email</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vendors as $vendor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $vendor->company_name }}</td>
                    <td>{{ $vendor->email }}</td>
                    <td>{{ $vendor->category }}</td>
                    <td>
                        @if ($vendor->approval_status === 'approved')
                            <span class="badge bg-success">✅ Disetujui</span>
                        @elseif ($vendor->approval_status === 'rejected')
                            <span class="badge bg-danger">❌ Ditolak</span>
                        @else
                            <span class="badge bg-secondary">⌛ Menunggu</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <a href="{{ route('admin.vendor.detail', $vendor->id) }}" class="btn-action" style="text-align: center;">🔍</a>

                            <form action="{{ route('admin.vendor.ubah-status', $vendor->id) }}" method="POST">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="form-select-sm">
                                    <option value="pending" {{ $vendor->approval_status === 'pending' ? 'selected' : '' }}>⌛ Menunggu</option>
                                    <option value="approved" {{ $vendor->approval_status === 'approved' ? 'selected' : '' }}>✅ Setujui</option>
                                    <option value="rejected" {{ $vendor->approval_status === 'rejected' ? 'selected' : '' }}>❌ Tolak</option>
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

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        if (!$.fn.DataTable.isDataTable('#tabel-vendor')) {
            $('#tabel-vendor').DataTable({
                ordering: false,
                pageLength: 5,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Tidak ada data",
                    emptyTable: "Tidak ada data tersedia",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    }
                }
            });
        }
    });
</script>
@endpush
