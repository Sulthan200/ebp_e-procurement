@extends('layouts.vendor.vendor')

@section('title', 'Detail Tender')

@section('content')
<div class="container mt-4">
    <h2>{{ $tender->nama }}</h2>

    <div class="mb-3">
        <p><strong>Kode Tender:</strong> {{ $tender->kode_tender }}</p>
        <p><strong>Kategori:</strong> {{ $tender->kategori }}</p>
        <p><strong>Divisi Peminta:</strong> {{ $tender->divisi_peminta }}</p>
        <p><strong>Deskripsi:</strong><br> {{ $tender->deskripsi }}</p>
        <p><strong>Nilai Estimasi:</strong> Rp {{ number_format($tender->nilai_estimasi, 0, ',', '.') }}</p>
        <p><strong>Batas Akhir:</strong> {{ \Carbon\Carbon::parse($tender->batas_akhir)->translatedFormat('d F Y') }}</p>
        <p><strong>Status:</strong> 
            @if($tender->status == 'dibuka')
                <span class="badge bg-success">Dibuka</span>
            @elseif($tender->status == 'ditutup')
                <span class="badge bg-secondary">Ditutup</span>
            @elseif($tender->status == 'selesai')
                <span class="badge bg-info">Selesai</span>
            @else
                <span class="badge bg-warning text-dark">Draft</span>
            @endif
        </p>

        @if($tender->dokumen_pendukung)
        <p>
            <strong>Dokumen Teknis:</strong> 
            <a href="{{ asset('storage/' . $tender->dokumen_pendukung) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                📄 Download PDF
            </a>
        </p>
        @endif
    </div>

    {{-- Form Upload Penawaran --}}
    @if(!$penawaran)
        <hr>
        <h5>📤 Ajukan Penawaran</h5>

        {{-- ✅ Tambahan: Validasi Error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vendor.penawaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="tender_id" value="{{ $tender->id }}">

            <div class="mb-3">
                <label for="dokumen_administrasi" class="form-label">📎 Dokumen Administrasi (PDF)</label>
                <input type="file" class="form-control" name="dokumen_administrasi" required accept=".pdf">
            </div>

            <div class="mb-3">
                <label for="dokumen_teknis" class="form-label">📎 Dokumen Teknis (PDF)</label>
                <input type="file" class="form-control" name="dokumen_teknis" required accept=".pdf">
            </div>

            <div class="mb-3">
                <label for="dokumen_harga" class="form-label">📎 Dokumen Penawaran Harga (PDF)</label>
                <input type="file" class="form-control" name="dokumen_harga" required accept=".pdf">
            </div>

            <button type="submit" class="btn btn-success">✅ Kirim Penawaran</button>
        </form>
    @else
        <hr>
        <div class="alert alert-info">✅ Anda sudah mengirim penawaran untuk tender ini.</div>
    @endif

    <a href="{{ route('vendor.tender.index') }}" class="btn btn-secondary mt-3">← Kembali ke Daftar Tender</a>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('penawaran_berhasil'))
<script>
    Swal.fire({
        title: '✅ Penawaran Dikirim!',
        text: 'Penawaran Anda telah berhasil dikirim.',
        icon: 'success',
        showCancelButton: true,
        confirmButtonText: '📄 Lihat Penawaran Saya',
        cancelButtonText: 'Tutup',
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ route('vendor.penawaran.index') }}";
        }
    });
</script>
@endif
@endpush
