@extends('layouts.vendor.vendor')

@section('content')
<div class="container mt-4">
    <h3>📝 Detail Aanwijzing</h3>
    <p><strong>Tender:</strong> {{ $aanwijzing->tender->nama }}</p>
    <p><strong>Jadwal:</strong> {{ \Carbon\Carbon::parse($aanwijzing->tanggal)->translatedFormat('d F Y H:i') }}</p>
    <p><strong>Lokasi:</strong> {{ $aanwijzing->lokasi }}</p>
    <p><strong>Catatan:</strong> {{ $aanwijzing->catatan }}</p>

    @if($kehadiran)
        <div class="alert alert-success mt-3">
            ✅ Anda telah mengonfirmasi kehadiran pada aanwijzing ini.
        </div>
    @else
        <form method="POST" action="{{ route('vendor.aanwijzing.konfirmasi', $aanwijzing->id) }}">
            @csrf
            <button type="submit" class="btn btn-success mt-3">✅ Konfirmasi Kehadiran</button>
        </form>
    @endif

    <a href="{{ route('vendor.aanwijzing.index') }}" class="btn btn-secondary mt-3">← Kembali ke Jadwal</a>
</div>
@endsection
