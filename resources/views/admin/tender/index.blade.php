@extends('layouts.admin.admin')

@section('title', 'Daftar Tender')

@section('content')

{{-- STICKY HEADER --}}
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📄</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Daftar Tender</h2>
            <p class="text-muted mb-0">Berikut daftar tender yang telah dibuat:</p>
        </div>
    </div>
    <a href="{{ route('admin.tender.create') }}" class="btn btn-success" style="padding: 8px 16px; font-weight: 600; border-radius: 6px;">
        + Tambah Tender
    </a>
</div>

{{-- ISI TENDER --}}
<div class="container py-4">
    @if ($tenders->isEmpty())
    <div style="background-color: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; color: #856404;">
        Belum ada data tender.
    </div>
    @else

    {{-- Filter --}}
    <div class="tender-filter-wrapper clearfix mb-3">
        <form method="GET" action="{{ route('admin.tender.index') }}">
            <label for="status">Filter Status:</label>
            <select name="status" id="status" onchange="this.form.submit()">
                <option value="all" {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}>Semua</option>
                <option value="dibuka" {{ ($status ?? '') == 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                <option value="ditutup" {{ ($status ?? '') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                <option value="draft" {{ ($status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="arsip" {{ ($status ?? '') == 'arsip' ? 'selected' : '' }}>Arsip</option>
            </select>
        </form>
    </div>

    {{-- Tabel --}}
    <table id="tabel-vendor" style="width: 100%; border-collapse: collapse;">
        <thead style="background: #f4f4f4;">
            <tr>
                <th style="padding: 10px; border: 1px solid #ccc;">No</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Pengajuan</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Kode</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Nama</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Kategori</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Status</th>
                <th style="padding: 10px; border: 1px solid #ccc;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tenders as $tender)
            <tr>
                <td>
                    @if ($tender->pengajuan)
                    [{{ $tender->pengajuan->kode_pengadaan }}] {{ $tender->pengajuan->nama_barang }}
                    @else
                    <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tender->kode_tender }}</td>
                <td>{{ $tender->nama }}</td>
                <td>{{ $tender->kategori }}</td>
                <td>{{ $tender->status }}</td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 5px;">
                        <a href="{{ route('admin.tender.show', $tender->id) }}" class="btn-action btn-detail">ℹ️</a>
                        <a href="{{ route('admin.tender.edit', $tender->id) }}" class="btn-action btn-edit">✏️</a>
                        <form action="{{ route('admin.tender.destroy', $tender->id) }}" method="POST" class="form-delete" style="display: contents;">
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