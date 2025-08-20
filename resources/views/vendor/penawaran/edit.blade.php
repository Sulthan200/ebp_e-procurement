@extends('layouts.vendor.vendor')

@section('title', 'Edit Penawaran')

@section('content')
<div class="container mt-4">
    <h2>✏️ Edit Penawaran</h2>
    <p><strong>Tender:</strong> {{ $penawaran->tender->nama }}</p>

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

    <form action="{{ route('vendor.penawaran.update', $penawaran->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="dokumen_administrasi" class="form-label">📎 Dokumen Administrasi (PDF)</label>
            <input type="file" class="form-control" name="dokumen_administrasi" accept=".pdf">
            @if ($penawaran->dokumen_administrasi)
                <small class="text-muted">
                    File saat ini: 
                    <a href="{{ asset('storage/' . $penawaran->dokumen_administrasi) }}" target="_blank">Lihat</a>
                </small>
            @endif
        </div>

        <div class="mb-3">
            <label for="dokumen_teknis" class="form-label">📎 Dokumen Teknis (PDF)</label>
            <input type="file" class="form-control" name="dokumen_teknis" accept=".pdf">
            @if ($penawaran->dokumen_teknis)
                <small class="text-muted">
                    File saat ini: 
                    <a href="{{ asset('storage/' . $penawaran->dokumen_teknis) }}" target="_blank">Lihat</a>
                </small>
            @endif
        </div>

        <div class="mb-3">
            <label for="dokumen_harga" class="form-label">📎 Dokumen Harga (PDF)</label>
            <input type="file" class="form-control" name="dokumen_harga" accept=".pdf">
            @if ($penawaran->dokumen_harga)
                <small class="text-muted">
                    File saat ini: 
                    <a href="{{ asset('storage/' . $penawaran->dokumen_harga) }}" target="_blank">Lihat</a>
                </small>
            @endif
        </div>

        <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
        <a href="{{ route('vendor.penawaran.index') }}" class="btn btn-secondary">← Batal</a>
    </form>
</div>
@endsection
