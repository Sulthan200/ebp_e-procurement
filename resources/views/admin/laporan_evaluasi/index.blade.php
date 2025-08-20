<!-- @extends('layouts.admin.admin')

@section('title', 'Laporan Evaluasi Penawaran')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📊</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Laporan Evaluasi Penawaran</h2>
            <p class="text-muted mb-0">Rekap hasil evaluasi semua penawaran vendor.</p>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- Filter --}}
    <form method="GET" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
            <label class="form-label">Cari Nama Tender / Vendor</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="lolos" {{ request('status') === 'lolos' ? 'selected' : '' }}>✅ Lolos</option>
                <option value="tidak_lolos" {{ request('status') === 'tidak_lolos' ? 'selected' : '' }}>❌ Tidak Lolos</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">🔍 Filter</button>
        </div>
    </form>

    <div class="mb-3 text-end">
        <a href="{{ route('admin.laporan-evaluasi.pdf', request()->only('status', 'keyword')) }}"
           class="btn btn-danger">
            🖨️ Export PDF
        </a>
    </div>

    @if ($evaluasiList->isEmpty())
        <div class="alert alert-warning">Belum ada data evaluasi penawaran.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Nama Tender</th>
                    <th>Vendor</th>
                    <th>Evaluasi Administratif</th>
                    <th>Evaluasi Teknis</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($evaluasiList as $e)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $e->tender->nama ?? '-' }}</td>
                    <td>{{ $e->vendor->company_name ?? '-' }}</td>
                    <td>
                        @if ($e->evaluasi_administratif === 'lolos')
                            <span class="badge bg-success">✅ Lolos</span>
                        @else
                            <span class="badge bg-danger">❌ Tidak Lolos</span>
                        @endif
                    </td>
                    <td>
                        @if ($e->evaluasi_teknis === 'lolos')
                            <span class="badge bg-success">✅ Lolos</span>
                        @else
                            <span class="badge bg-danger">❌ Tidak Lolos</span>
                        @endif
                    </td>
                    <td>{{ $e->catatan_admin ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection -->
