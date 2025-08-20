@extends('layouts.vendor.vendor')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">📋 Daftar Tender Terbuka</h2>
    <p class="text-muted">Tender-tender berikut tersedia untuk Anda sebagai vendor.</p>

    {{-- Form Filter dan Pencarian --}}
    <form method="GET" action="{{ route('vendor.tender.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-md-5">
            <label for="search" class="form-label">Cari Nama Tender</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control" placeholder="Contoh: laptop">
        </div>
        <div class="col-md-4">
            <label for="kategori" class="form-label">Filter Kategori</label>
            <select name="kategori" id="kategori" class="form-select">
                <option value="">-- Semua Kategori --</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Terapkan</button>
        </div>
    </form>

    <!-- {{-- Flash message jika ada --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif -->

    {{-- Tabel daftar tender --}}
    <div class="table-responsive mt-2">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No</th>
                    <th>Nama Tender</th>
                    <th>Deskripsi</th>
                    <th>Batas Akhir</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenders as $index => $tender)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tender->nama }}</td>
                    <td>{{ Str::limit($tender->deskripsi, 80) }}</td>
                    <td>{{ \Carbon\Carbon::parse($tender->batas_akhir)->translatedFormat('d F Y') }}</td>
                    <td>
                        <a href="{{ route('vendor.tender.detail', ['id' => $tender->id]) }}" class="btn btn-sm btn-primary">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada tender ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
