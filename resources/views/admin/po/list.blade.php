@extends('layouts.admin.admin')

@section('title', 'Daftar Purchase Order')

@section('content')

{{-- Sticky Header --}}
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📄</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Daftar Purchase Order</h2>
            <p class="text-muted mb-0">Berikut daftar PO yang telah diterbitkan.</p>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- ✅ Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- 🔍 Filter Pencarian --}}
    <form method="GET" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
            <label class="form-label">Cari Nama Tender / Vendor</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Contoh: ATK atau PT Maju">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-action w-100">🔎 Filter</button>
            <a href="{{ route('admin.po.list') }}" class="btn btn-action w-100">♻️ Reset</a>
        </div>
    </form>

    {{-- ✅ Tombol Export PDF --}}
    <div class="mb-3 text-end">
        <a href="{{ route('admin.po.export.pdf') }}" class="btn btn-action">
            🖨️ Export Semua PO (PDF)
        </a>
    </div>

    @if ($poList->isEmpty())
        <div class="alert alert-warning">
            Belum ada PO yang diterbitkan.
        </div>
    @else
        <div class="table-responsive">
            <table id="tabel-vendor" class="table table-striped table-bordered" style="width: 100%;">
                <thead class="bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor PO</th>
                        <th>Tanggal Terbit</th>
                        <th>Nama Tender</th>
                        <th>Vendor</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($poList as $po)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $po->kode_po }}</td>
                        <td>{{ \Carbon\Carbon::parse($po->tanggal_terbit)->format('d-m-Y') }}</td>
                        <td>{{ $po->penawaran->tender->nama ?? '-' }}</td>
                        <td>{{ $po->penawaran->vendor->company_name ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ asset('storage/' . $po->file_po) }}" target="_blank" class="btn btn-detail btn-action" title="Lihat File PO">📎</a>

                            <a href="{{ route('admin.po.edit', $po->id) }}" class="btn btn-edit btn-action" title="Edit PO">✏️</a>

                            <form action="{{ route('admin.po.destroy', $po->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-action" onclick="return confirm('Yakin ingin menghapus PO ini?')" title="Hapus PO">🗑️</button>
                            </form>

                            <a href="{{ route('admin.po.detail.pdf', $po->id) }}"
                               class="btn btn-sm btn-action"
                               title="Export PDF PO">
                                🖨️
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

