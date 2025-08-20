@extends('layouts.admin.admin')

@section('title', 'Laporan Pengadaan')

@section('content')
{{-- Sticky Header --}}
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📊</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Laporan Pengadaan</h2>
            <p class="text-muted mb-0">Rekap pengadaan berdasarkan divisi, nominal, vendor, dan status.</p>
        </div> 
    </div>
</div>

<div class="container py-4">
    {{-- Filter --}}
 <div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Filter Laporan Pengadaan</h5>
    <a href="{{ route('admin.laporanpengadaan.pdf', request()->all()) }}" class="btn-action btn-danger" style="font-weight: 500; padding: 8px 16px;">
        📄 Export PDF
    </a>
</div>

<form method="GET" action="{{ route('admin.laporanpengadaan.index') }}" class="d-flex flex-wrap align-items-end gap-3 mb-4">
    {{-- Filter Waktu --}}
    <div>
        <label for="filter" class="form-label"><strong>Filter Waktu</strong></label>
        <select name="filter" id="filter" class="form-select" required style="min-width: 140px;">
            <option value="">-- Pilih --</option>
            <option value="mingguan" {{ request('filter') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
            <option value="bulanan" {{ request('filter') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="tahunan" {{ request('filter') == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
        </select>
    </div>

    {{-- Bulan --}}
    <div>
        <label for="bulan" class="form-label"><strong>Bulan</strong></label>
        <select name="bulan" id="bulan" class="form-select" style="min-width: 140px;">
            <option value="">-- Semua Bulan --</option>
            @foreach(range(1, 12) as $m)
                <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Tahun --}}
    <div>
        <label for="tahun" class="form-label"><strong>Tahun</strong></label>
        <select name="tahun" id="tahun" class="form-select" style="min-width: 140px;">
            <option value="">-- Semua Tahun --</option>
            @for ($y = now()->year; $y >= 2020; $y--)
                <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>

    {{-- Tombol --}}
    <div class="ms-auto">
        <button type="submit" class="btn btn-primary mt-3">
            🔍 Tampilkan
        </button>
    </div>
</form>

    @if ($tenders->isEmpty())
        <div class="alert alert-warning">Belum ada data pengadaan untuk periode ini.</div>
    @else
        <table id="tabel-vendor" class="table table-striped table-bordered" style="width: 100%;">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Kode Tender</th>
                    <th>Nama Tender</th>
                    <th>Kategori</th>
                    <th>Divisi</th>
                    <th>Status</th>
                    <th>Estimasi</th>
                    <th>Jumlah Vendor</th>
                    <th>PO Diterbitkan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tenders as $tender)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $tender->kode_tender }}</td>
                    <td>{{ $tender->nama }}</td>
                    <td>{{ $tender->kategori }}</td>
                    <td>{{ $tender->divisi_peminta }}</td>
                    <td>
                        @if ($tender->status === 'dibuka')
                            <span class="badge bg-success">Dibuka</span>
                        @elseif ($tender->status === 'ditutup')
                            <span class="badge bg-secondary">Ditutup</span>
                        @else
                            <span class="badge bg-dark">{{ ucfirst($tender->status) }}</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($tender->nilai_estimasi, 0, ',', '.') }}</td>
                    <td>{{ $tender->penawaran->pluck('vendor_id')->unique()->count() }}</td>
                    <td>
                        @php
                            $po = $tender->penawaran->firstWhere('purchaseOrder', '!=', null);
                        @endphp
                        @if ($po)
                            ✅ Ya
                        @else
                            ❌ Tidak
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
        if (!$.fn.DataTable.isDataTable('#tabel-laporan')) {
            $('#tabel-laporan').DataTable({
                ordering: false,
                pageLength: 10,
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
