@extends('layouts.admin.admin')

@section('title', 'Vendor Disetujui')

@section('content')

{{-- STICKY HEADER --}}
<div id="sticky-bar" class="d-flex justify-content-between align-items-center px-4 py-3">
    <div class="tender-header d-flex align-items-center gap-3">
        <div class="tender-header-icon">✅</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Vendor Disetujui</h2>
            <p class="text-muted mb-0">Daftar vendor yang telah disetujui oleh admin:</p>
        </div>
    </div>
</div>

<div class="container py-4">

    {{-- 🔍 Form Filter dan Pencarian --}}
    <form method="GET" class="mb-4 d-flex flex-wrap align-items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama / email / kategori / username" style="max-width: 260px;">
        <button type="submit" class="btn btn-sm btn-primary">🔍 Filter</button>
    </form>

    @if ($vendors->isEmpty())
        <div style="background-color: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 6px; color: #856404;">
            Tidak ada vendor disetujui.
        </div>
    @else
        <table id="tabel-vendor" class="table table-striped table-bordered" style="width: 100%;">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Email</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Diperbarui Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vendors as $vendor)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $vendor->company_name }}</td>
                    <td>{{ $vendor->email }}</td>
                    <td>{{ $vendor->category }}</td>
                    <td>
                        <span class="badge bg-success">✅ Disetujui</span>
                    </td>
                    <td>{{ $vendor->updated_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            {{-- 🔃 Ganti Status --}}
                            <form action="{{ route('admin.vendor.ubah-status', $vendor->id) }}" method="POST">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                    <option value="pending" {{ $vendor->approval_status === 'pending' ? 'selected' : '' }}>⌛ Menunggu</option>
                                    <option value="approved" {{ $vendor->approval_status === 'approved' ? 'selected' : '' }}>✅ Setujui</option>
                                    <option value="rejected" {{ $vendor->approval_status === 'rejected' ? 'selected' : '' }}>❌ Tolak</option>
                                </select>
                            </form>

                            {{-- 🔍 Detail --}}
                            <a href="{{ route('admin.vendor.detail', $vendor->id) }}" class="btn-action btn-detail " style="padding: 5px 10px; font-size: 13px;">
                                🔍 Detail
                            </a>
                        </div>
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
        if (!$.fn.DataTable.isDataTable('#tabel-vendor')) {
            $('#tabel-vendor').DataTable({
                ordering: false,
                pageLength: 5,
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
