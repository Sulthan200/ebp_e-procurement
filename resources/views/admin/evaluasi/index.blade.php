@extends('layouts.admin.admin')

@section('title', 'Evaluasi Penawaran')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
        color: #333;
    }

    .container {
        padding: 24px;
    }

    h2, h5 {
        margin-bottom: 12px;
        font-weight: bold;
    }

    .alert-warning {
        padding: 12px;
        background-color: #fff3cd;
        border: 1px solid #ffeeba;
        border-radius: 6px;
        color: #856404;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    th, td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background-color: #f1f1f1;
    }

    .badge {
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: bold;
        display: inline-block;
    }

    .bg-success {
        background-color: #28a745;
        color: white;
    }

    .bg-danger {
        background-color: #dc3545;
        color: white;
    }

    .bg-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .btn-set-menang {
        background-color: #007bff;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        color: #fff;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-set-menang:hover {
        background-color: #0056b3;
    }
</style>

<div class="container">
    <h2>📊 Evaluasi Penawaran</h2>
    <h5>📁 Evaluasi Berbasis Nilai Bobot</h5>

    @if ($evaluasiList->isEmpty())
        <div class="alert-warning">Belum ada evaluasi yang dilakukan.</div>
    @else
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tender</th>
                        <th>Vendor</th>
                        <th>Nilai Teknis</th>
                        <th>Nilai Harga</th>
                        <th>Total Nilai</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($evaluasiList as $i => $evaluasi)
                        @php
                            $status = $evaluasi->status ?? 'pending';
                        @endphp
                        <tr @if($status === 'menang') style="background-color: #e6ffee;" @endif>
                            <td><strong>#{{ $i + 1 }}</strong></td>
                            <td>{{ $evaluasi->tender->nama ?? '-' }}</td>
                            <td>{{ $evaluasi->vendor->company_name ?? '-' }}</td>
                            <td>{{ $evaluasi->nilai_teknis ?? '-' }}</td>
                            <td>{{ $evaluasi->nilai_harga ?? '-' }}</td>
                            <td><strong>{{ $evaluasi->total_nilai ?? '-' }}</strong></td>
                            <td>{{ $evaluasi->catatan_admin ?? '-' }}</td>
                            <td>
                                @if ($status == 'menang')
                                    <span class="badge bg-success">🏆 Menang</span>
                                @elseif ($status == 'diterima')
                                    <span class="badge bg-success">Diterima</span>
                                @elseif ($status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $evaluasi->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                @if ($status === 'diterima')
                                    <form method="POST" action="{{ route('admin.evaluasi.setMenang', $evaluasi->id) }}">
                                        @csrf
                                        <button type="submit" class="btn-set-menang">Jadikan Pemenang</button>
                                    </form>
                                @elseif ($status === 'menang')
                                    <em>✅ Pemenang</em>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
