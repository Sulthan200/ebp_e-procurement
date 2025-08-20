@extends('layouts.vendor.vendor')

@section('title', 'Dokumen Legalitas')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📑 Unggah / Perbarui Dokumen Legalitas</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendor.dokumen.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @php
            $fields = [
                'npwp_file'        => '🧾 NPWP (Scan)',
                'siup'             => '📂 SIUP',
                'tdp'              => '📄 TDP / NIB',
                'akta_perusahaan'  => '📑 Akta Perusahaan',
                'domisili'         => '🏢 Surat Domisili',
                'lainnya'          => '📎 Dokumen Lainnya'
            ];
        @endphp

        @if ($dokumen)
            @foreach ($fields as $field => $label)
                @php
                    $statusField = $field === 'npwp_file' ? 'npwp_status' : $field . '_status';
                    $status = $dokumen->$statusField ?? 'pending';
                    $statusBadge = match($status) {
                        'valid' => '✅ Valid',
                        'invalid' => '❌ Tidak Valid',
                        default => '⏳ Pending'
                    };
                @endphp

                <div class="mb-4">
                    <label for="{{ $field }}" class="form-label">
                        {{ $label }} <span class="text-muted">({{ $statusBadge }})</span>
                    </label>
                    <input type="file" name="{{ $field }}" class="form-control" accept="application/pdf">
                    @if ($dokumen->$field)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $dokumen->$field) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                🔍 Lihat File Sebelumnya
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach

            <button type="submit" class="btn btn-success">💾 Simpan Dokumen</button>
        @else
            <div class="alert alert-warning">⚠️ Anda belum memiliki data dokumen. Silakan hubungi admin.</div>
        @endif
    </form>
</div>
@endsection

@push('styles')
<style>
    .form-label {
        font-weight: 500;
    }
    .alert {
        border-radius: 6px;
    }
</style>
@endpush
