@extends('layouts.admin.admin')

@section('title', 'Log Aktivitas Vendor')

@section('content')
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">📋</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Log Aktivitas Vendor</h2>
            <p class="text-muted mb-0">Riwayat aktivitas semua vendor di sistem.</p>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- ✅ Tombol Export PDF --}}
    <div class="mb-3 text-end">
        <a href="{{ route('admin.vendor.log.export.pdf') }}" class="btn btn-danger">
            🖨️ Export Log Aktivitas (PDF)
        </a>
    </div>

    @if ($logs->isEmpty())
        <div class="alert alert-warning">Belum ada aktivitas vendor yang tercatat.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Vendor</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Performed By</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}</td>
                        <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                        <td>{{ $log->vendor->company_name ?? '-' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->performed_by ?? 'Sistem' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
