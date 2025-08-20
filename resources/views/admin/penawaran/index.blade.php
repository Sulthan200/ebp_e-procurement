@extends('layouts.admin.admin')

@section('title', 'Review Penawaran')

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
        margin: 0 16px 32px;
    }

    .form-label {
        font-weight: 600;
        margin-right: 8px;
    }

    select.form-select {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    .alert-warning {
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        padding: 15px;
        border-radius: 6px;
        color: #856404;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }

    thead {
        background-color: #f1f1f1;
    }

    th, td {
        padding: 12px 14px;
        border: 1px solid #dee2e6;
        text-align: left;
    }

    .btn-action {
        background-color: #e9ecef;
        padding: 6px 10px;
        margin-right: 6px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        color: #333;
        font-size: 14px;
        display: inline-block;
    }

    .btn-action:hover {
        background-color: #d6d8db;
    }

    .text-danger {
        color: #dc3545;
        font-weight: 600;
    }

    form {
        display: inline;
    }
</style>

<div id="sticky-bar">
    <div class="tender-header">
        <div class="tender-header-icon">📝</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Review Penawaran</h2>
            <p class="text-muted mb-0">Daftar penawaran yang telah diajukan oleh vendor.</p>
        </div>
    </div>
</div>

<div class="container py-4">
    {{-- Filter berdasarkan Tender --}}
    <form method="GET" class="mb-3">
        <label for="tender_id" class="form-label">Filter Tender:</label>
        <select name="tender_id" id="tender_id" class="form-select" onchange="this.form.submit()">
            <option value="">🔽 Semua Tender</option>
            @foreach ($tenders as $t)
                <option value="{{ $t->id }}" {{ request('tender_id') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama }}
                </option>
            @endforeach
        </select>
    </form>

    @if ($penawaran->isEmpty())
        <div class="alert-warning">
            Belum ada data review penawaran.
        </div>
    @else
        <table id="tabel-penawaran">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tender</th>
                    <th>Vendor</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penawaran as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->tender->nama }}</td>
                        <td>{{ $p->vendor->company_name }}</td>
                        <td>
                            <a href="{{ route('admin.penawaran.show', $p->id) }}" class="btn-action">🔍 Detail</a>

                            @if ($p->status !== 'ditolak')
                                <a href="{{ route('admin.evaluasi.create', $p->id) }}" class="btn-action">📝 Evaluasi</a>

                                <form action="{{ route('admin.penawaran.tolak', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak penawaran ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn-action text-danger">❌ Tolak</button>
                                </form>
                            @else
                                <span class="text-danger">❌ Ditolak</span>
                            @endif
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
        $('#tabel-penawaran').DataTable({
            ordering: true,
            pageLength: 10
        });
    });
</script>
@endpush
