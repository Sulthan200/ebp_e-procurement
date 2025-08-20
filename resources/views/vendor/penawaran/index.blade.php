@extends('layouts.vendor.vendor')

@section('title', 'Daftar Penawaran')

@section('content')
<div class="container mt-4">
    <h2 class="mb-2">📄 Penawaran Saya</h2>
    <p class="text-muted">Halaman ini menampilkan daftar penawaran yang telah Anda ajukan.</p>

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Filter Status --}}
    <form method="GET" action="{{ route('vendor.penawaran.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-md-4">
            <label for="status" class="form-label">Filter Status</label>
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">🔽 Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>✅ Diterima</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                <option value="menang" {{ request('status') == 'menang' ? 'selected' : '' }}>🏆 Menang</option>
            </select>
        </div>
    </form>

    {{-- Tabel Penawaran --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Tender</th>
                    <th>Status</th>
                    <th>Tgl Kirim</th>
                    <th>Dokumen</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penawaran as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->kode_penawaran }}</td>
                    <td>{{ $item->tender->nama }}</td>
                    <td>
                        @switch($item->status)
                            @case('pending')
                                <span class="badge bg-warning text-dark">⏳ Pending</span>
                                @break
                            @case('diterima')
                                <span class="badge bg-success">✅ Diterima</span>
                                @break
                            @case('ditolak')
                                <span class="badge bg-danger">❌ Ditolak</span>
                                @break
                            @case('menang')
                                <span class="badge bg-primary">🏆 Menang</span>
                                @break
                            @default
                                <span class="badge bg-secondary">Tidak Diketahui</span>
                        @endswitch
                    </td>
                    <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $item->dokumen_administrasi) }}" target="_blank">Administrasi</a> |
                        <a href="{{ asset('storage/' . $item->dokumen_teknis) }}" target="_blank">Teknis</a> |
                        <a href="{{ asset('storage/' . $item->dokumen_harga) }}" target="_blank">Harga</a>
                    </td>
                    <td>
                        <a href="{{ route('vendor.penawaran.detail', $item->id) }}" class="btn btn-sm btn-primary">Detail</a>
                        @if($item->status == 'pending')
                        <a href="{{ route('vendor.penawaran.edit', $item->id) }}" class="btn btn-sm btn-warning ms-1">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada penawaran diajukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
