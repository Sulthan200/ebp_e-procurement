@extends('layouts.vendor.vendor')

@section('content')
<div class="container mt-4">
    <h2 class="mb-2">📅 Jadwal Aanwijzing</h2>
    <p class="text-muted">Berikut adalah pengarahan teknis (aanwijzing) dari tender yang Anda ikuti.</p>

    <!-- {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif -->

    {{-- 🔍 Form Filter --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="🔍 Cari Tender..."
                value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>

        <div class="col-md-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="belum_hadir" id="belum_hadir"
                    {{ request()->has('belum_hadir') ? 'checked' : '' }}>
                <label class="form-check-label" for="belum_hadir">
                    Hanya yang belum dikonfirmasi
                </label>
            </div>
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">Terapkan</button>
            <a href="{{ route('vendor.aanwijzing.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    @if($aanwijzing->isEmpty())
        <div class="alert alert-info">Belum ada pengarahan teknis yang tersedia.</div>
    @else
    <div class="table-responsive mt-3">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Tender</th>
                    <th>Waktu</th>
                    <th>Tempat</th>
                    <th>Catatan</th>
                    <th>Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($aanwijzing as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->tender->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y H:i') }}</td>
                    <td>{{ $item->tempat }}</td>
                    <td>{{ $item->catatan ?? '-' }}</td>
                    <td>
                        @if($item->kehadiran->contains('vendor_id', auth('vendor')->id()))
                            <span class="badge bg-success">✅ Dikonfirmasi</span>
                        @else
                            <form action="{{ route('vendor.aanwijzing.konfirmasi', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    Konfirmasi Hadir
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
