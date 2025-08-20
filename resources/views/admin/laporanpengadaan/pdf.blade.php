<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengadaan - {{ $periode }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        p.periode {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-style: italic;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status {
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Laporan Pengadaan</h2>
    <p class="periode">Periode: {{ $periode }}</p>

    {{-- 🔍 Informasi Filter Pencarian --}}
    @if(request()->filled('keyword') || request()->filled('start_date') || request()->filled('end_date'))
        <table style="margin-bottom: 20px; width: 100%; font-size: 11px;">
            <tr>
                @if(request()->filled('keyword'))
                    <td><strong>🔍 Pencarian:</strong> {{ request('keyword') }}</td>
                @endif
                @if(request()->filled('start_date'))
                    <td><strong>📅 Dari Tanggal:</strong> {{ \Carbon\Carbon::parse(request('start_date'))->format('d-m-Y') }}</td>
                @endif
                @if(request()->filled('end_date'))
                    <td><strong>📅 Hingga Tanggal:</strong> {{ \Carbon\Carbon::parse(request('end_date'))->format('d-m-Y') }}</td>
                @endif
            </tr>
        </table>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tender</th>
                <th>Nama Tender</th>
                <th>Kategori</th>
                <th>Divisi Peminta</th>
                <th>Status</th>
                <th>Estimasi</th>
                <th>Jumlah Vendor</th>
                <th>PO Diterbitkan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tenders as $index => $tender)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $tender->kode_tender }}</td>
                <td>{{ $tender->nama }}</td>
                <td>{{ $tender->kategori }}</td>
                <td>{{ $tender->divisi_peminta }}</td>
                <td class="status">
                    @if ($tender->status === 'dibuka')
                        Dibuka
                    @elseif ($tender->status === 'ditutup')
                        Ditutup
                    @else
                        {{ ucfirst($tender->status) }}
                    @endif
                </td>
                <td class="text-right">Rp {{ number_format($tender->nilai_estimasi, 0, ',', '.') }}</td>
                <td class="text-center">
                    {{ $tender->penawaran->pluck('vendor_id')->unique()->count() }}
                </td>
                <td class="text-center">
                    @php
                        $po = $tender->penawaran->firstWhere('purchaseOrder');
                    @endphp
                    {{ $po ? 'Ya' : 'Tidak' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data pengadaan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
