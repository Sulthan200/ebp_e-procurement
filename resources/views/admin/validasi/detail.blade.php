@extends('layouts.admin.admin')

@section('title', 'Detail Vendor')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
    }

    #sticky-bar-detail {
        background-color: #f1f1f1;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ccc;
    }

    .tender-header {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .tender-header-icon {
        font-size: 1.6rem;
    }

    .tender-header-text h2 {
        margin: 0;
        font-size: 1.4rem;
        color: #333;
    }

    .tender-header-text p {
        margin: 0;
        font-size: 0.9rem;
        color: #777;
    }

    .btn-custom {
        padding: 6px 12px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 0.85rem;
        margin-right: 5px;
        border: none;
        cursor: pointer;
    }

    .btn-kembali {
        background-color: #6c757d;
    }

    .btn-simpan {
        background-color: #28a745;
    }

    .container {
        padding: 1.5rem;
    }

    .card-tender {
        background-color: #fff;
        padding: 1.5rem;
        border-radius: 10px;
        border: 1px solid #ddd;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
    }

    .col-md-4, .col-md-6 {
        width: 100%;
        padding: 5px;
    }

    @media(min-width: 768px) {
        .col-md-4 {
            width: 33.3333%;
        }
        .col-md-6 {
            width: 50%;
        }
    }

    .badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.8rem;
        display: inline-block;
    }

    .bg-success {
        background-color: #d4edda;
        color: #155724;
    }

    .bg-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .bg-secondary {
        background-color: #e2e3e5;
        color: #383d41;
    }

    .form-select-sm {
        width: 100%;
        padding: 6px;
        font-size: 0.85rem;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    hr {
        border: 1px solid #eee;
        margin: 1.5rem 0;
    }

    h4 {
        margin-bottom: 1rem;
        color: #333;
    }

    .text-muted {
        color: #777;
    }

    .text-end {
        text-align: right;
    }

    .btn-outline-primary {
        padding: 5px 10px;
        font-size: 0.8rem;
        background-color: transparent;
        border: 1px solid #007bff;
        color: #007bff;
        border-radius: 5px;
        text-decoration: none;
    }

    ul.list-group {
        list-style: none;
        padding: 0;
    }

    .list-group-item {
        border: 1px solid #ddd;
        padding: 10px 15px;
        border-radius: 5px;
        margin-bottom: 10px;
        background-color: #fafafa;
    }

    .list-group-item strong {
        display: block;
        margin-bottom: 4px;
    }

    .small {
        font-size: 0.75rem;
    }
</style>

<div id="sticky-bar-detail">
    <div class="tender-header">
        <div class="tender-header-icon">🏢</div>
        <div class="tender-header-text">
            <h2 class="mb-0">Detail Vendor</h2>
            <p class="text-muted mb-0">Informasi lengkap vendor yang terdaftar</p>
        </div>
    </div>
    <div class="d-flex gap-2 align-items-center mt-2">
        <a href="{{ route('admin.validasi-vendor') }}" class="btn-custom btn-kembali">← Kembali</a>
        <a href="{{ route('admin.vendor.riwayat', $vendor->id) }}" class="btn-custom btn-kembali">📜 Lihat Riwayat Tender</a>
    </div>
</div>

<div class="container">
    <div class="card-tender">

        {{-- Informasi Umum Vendor --}}
        @php $info = [
            'Username' => $vendor->username,
            'Nama Perusahaan' => $vendor->company_name,
            'Email' => $vendor->email,
            'No. Telepon' => $vendor->phone,
            'Alamat' => $vendor->address,
            'Provinsi' => $vendor->province,
            'Kota' => $vendor->city,
            'Kode Pos' => $vendor->postal_code,
            'NPWP' => $vendor->npwp,
            'Kategori Vendor' => $vendor->category,
        ]; @endphp

        @foreach ($info as $label => $value)
        <div class="row mb-3">
            <div class="col-md-6"><strong>{{ $label }}:</strong></div>
            <div class="col-md-6">{{ $value ?? '-' }}</div>
        </div>
        @endforeach

        <div class="row mb-3">
            <div class="col-md-6"><strong>Status Validasi:</strong></div>
            <div class="col-md-6">
                @if ($vendor->approval_status === 'approved')
                    <span class="badge bg-success">✅ Disetujui</span>
                @elseif ($vendor->approval_status === 'rejected')
                    <span class="badge bg-danger">❌ Ditolak</span>
                @else
                    <span class="badge bg-secondary">⌛ Menunggu</span>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-md-6"><strong>Dibuat pada:</strong></div>
            <div class="col-md-6">{{ $vendor->created_at->format('d-m-Y H:i') }}</div>
        </div>

        {{-- Informasi PIC --}}
        <hr>
        <h4>👤 Data PIC (Person in Charge)</h4>
        @php $pic = [
            'Nama PIC' => $vendor->pic_nama,
            'Jabatan PIC' => $vendor->pic_jabatan,
            'Email PIC' => $vendor->pic_email,
            'No. Telepon PIC' => $vendor->pic_telepon,
        ]; @endphp

        @foreach ($pic as $label => $value)
        <div class="row mb-3">
            <div class="col-md-6"><strong>{{ $label }}:</strong></div>
            <div class="col-md-6">{{ $value ?? '-' }}</div>
        </div>
        @endforeach

        {{-- Dokumen Legalitas --}}
        <hr>
        <h4>📎 Dokumen Legalitas</h4>

        <form action="{{ route('admin.vendor.validasi-dokumen', $vendor->id) }}" method="POST">
            @csrf
            @php
                $dokumen = $vendor->dokumen;
                $dokumenFields = [
                    'npwp' => ['file' => 'npwp_file', 'label' => 'NPWP (Scan)'],
                    'siup' => ['file' => 'siup', 'label' => 'SIUP'],
                    'tdp' => ['file' => 'tdp', 'label' => 'TDP / NIB'],
                    'akta_perusahaan' => ['file' => 'akta_perusahaan', 'label' => 'Akta Perusahaan'],
                    'domisili' => ['file' => 'domisili', 'label' => 'Surat Domisili'],
                    'lainnya' => ['file' => 'lainnya', 'label' => 'Dokumen Lainnya'],
                ];
            @endphp

            @if ($dokumen)
                @foreach ($dokumenFields as $key => $data)
                    @php
                        $fileField = $data['file'];
                        $label = $data['label'];
                        $statusField = $key . '_status';
                    @endphp
                    <div class="row mb-2 align-items-center">
                        <div class="col-md-4"><strong>{{ $label }}:</strong></div>
                        <div class="col-md-4">
                            @if ($dokumen->$fileField)
                                <a href="{{ asset('storage/' . $dokumen->$fileField) }}" target="_blank" class="btn-outline-primary">📄 Lihat File</a>
                            @else
                                <span class="text-muted">Tidak diunggah</span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <select name="validasi[{{ $statusField }}]" class="form-select-sm">
                                <option value="pending" {{ $dokumen->$statusField == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="valid" {{ $dokumen->$statusField == 'valid' ? 'selected' : '' }}>✅ Valid</option>
                                <option value="invalid" {{ $dokumen->$statusField == 'invalid' ? 'selected' : '' }}>❌ Tidak Valid</option>
                            </select>
                        </div>
                    </div>
                @endforeach

                <div class="text-end mt-4">
                    <button type="submit" class="btn-custom btn-simpan">💾 Simpan Validasi</button>
                </div>
            @else
                <p class="text-muted">Belum ada dokumen legalitas yang diunggah oleh vendor.</p>
            @endif
        </form>

        {{-- Riwayat Aktivitas --}}
        <hr>
        <h4>🕘 Riwayat Aktivitas</h4>

        @if ($vendor->logs->isEmpty())
            <p class="text-muted">Belum ada riwayat aktivitas.</p>
        @else
            <ul class="list-group">
                @foreach ($vendor->logs as $log)
                    <li class="list-group-item">
                        <div><strong>{{ $log->created_at->format('d-m-Y H:i') }}</strong></div>
                        <div><strong>{{ ucfirst(str_replace('_', ' ', $log->action)) }}:</strong> {{ $log->description }}</div>
                        <div class="text-muted small">By: {{ $log->performed_by ?? 'Sistem' }}</div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
