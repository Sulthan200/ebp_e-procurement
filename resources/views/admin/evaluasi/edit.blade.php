@extends('layouts.admin.admin')

@section('title', 'Evaluasi Penawaran')

@section('content')
<div class="container py-4">
    <h2>✏️ Evaluasi Penawaran</h2>
    <p>Evaluasi untuk <strong>{{ $penawaran->vendor->company_name ?? '-' }}</strong> pada tender <strong>{{ $penawaran->tender->nama ?? '-' }}</strong></p>

    {{-- ✅ Alert Sukses jika ada --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ✅ Alert Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.evaluasi.update', $penawaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nilai_teknis" class="form-label">Nilai Teknis (0–100)</label>
            <input type="number" name="nilai_teknis" id="nilai_teknis" class="form-control" min="0" max="100"
                value="{{ old('nilai_teknis', $penawaran->nilai_teknis) }}" required>
            @error('nilai_teknis') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nilai_harga" class="form-label">Nilai Harga (0–100)</label>
            <input type="number" name="nilai_harga" id="nilai_harga" class="form-control" min="0" max="100"
                value="{{ old('nilai_harga', $penawaran->nilai_harga) }}" required>
            @error('nilai_harga') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan Evaluasi</label>
            <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Opsional">{{ old('catatan', $penawaran->catatan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">💾 Simpan Evaluasi</button>
        <a href="{{ route('admin.evaluasi.index', $penawaran->tender_id) }}" class="btn btn-secondary ms-2">← Kembali</a>
    </form>
</div>
@endsection
