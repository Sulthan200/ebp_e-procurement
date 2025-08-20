@extends('layouts.admin.admin')

@section('title', 'Edit Dokumen Vendor')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📑 Edit Dokumen Vendor - {{ $vendor->company_name }}</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Notifikasi error --}}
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

    <form action="{{ route('admin.vendor.update-dokumen', $vendor->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        @php
            $dokumen = $vendor->dokumen;
            $fields = [
                'npwp_file' => '🧾 NPWP (Scan)',
                'siup' => '📂 SIUP',
                'tdp' => '📄 TDP / NIB',
                'akta_perusahaan' => '📑 Akta Perusahaan',
                'domisili' => '🏢 Surat Domisili',
                'lainnya' => '📎 Dokumen Lainnya'
            ];
        @endphp

        @foreach ($fields as $field => $label)
            <div class="mb-4">
                <label for="{{ $field }}" class="form-label">{{ $label }} <small class="text-muted">(PDF maks. 2MB)</small></label>
                <input type="file" name="{{ $field }}" class="form-control" accept="application/pdf">

                @if ($dokumen && $dokumen->$field)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $dokumen->$field) }}" target="_blank" class="btn btn-sm btn-outline-primary">🔍 Lihat File Saat Ini</a>
                        <span class="text-muted ms-2">(Sudah ada file)</span>
                    </div>
                @else
                    <div class="mt-1 text-muted fst-italic">Belum ada file diunggah</div>
                @endif
            </div>
        @endforeach

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">💾 Simpan Dokumen</button>
            <a href="{{ route('admin.vendor.detail', $vendor->id) }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </form>
</div>
@endsection
