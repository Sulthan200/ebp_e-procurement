@extends('layouts.vendor.vendor')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">📄 Purchase Order (PO)</h2>
    <p class="text-muted">Berikut adalah daftar PO dari tender yang Anda menangi.</p>

    <!-- {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif -->

    {{-- Filter Form --}}
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="🔍 Cari tender..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="bulan" class="form-select">
                <option value="">📅 Bulan</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-2">
            <select name="tahun" class="form-select">
                <option value="">📆 Tahun</option>
                @foreach($tahunList as $tahun)
                    <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                        {{ $tahun }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Terapkan</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('vendor.po.index') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    {{-- Tombol Export PDF --}}
    <div class="mb-3">
        <a href="{{ route('vendor.po.export.pdf') }}" class="btn btn-outline-danger">
            📄 Export PDF
        </a>
    </div>

    @if($poList->isEmpty())
        <div class="alert alert-info">Belum ada PO yang tersedia untuk Anda.</div>
    @else
    <div class="table-responsive mt-4">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nomor PO</th>
                    <th>Nama Tender</th>
                    <th>Dokumen PO</th>
                    <th>Waktu Diterbitkan</th>
                    <th>Aksi</th> {{-- ✅ Kolom baru --}}
                </tr>
            </thead>
            <tbody>
                @foreach($poList as $i => $po)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $po->kode_po }}</td>
                    <td>{{ $po->penawaran->tender->nama }}</td>
                    <td>
                        @if($po->file_po)
                            <a href="{{ asset('storage/' . $po->file_po) }}" class="btn btn-sm btn-primary" target="_blank">
                                📥 Unduh PO
                            </a>
                        @else
                            <span class="text-muted">Belum tersedia</span>
                        @endif
                    </td>
                    <td>{{ $po->created_at->format('d M Y H:i') }}</td>
                    <td> {{-- ✅ Tombol detail --}}
                        <a href="{{ route('vendor.po.detail', $po->id) }}" class="btn btn-sm btn-outline-info">
                            Detail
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
