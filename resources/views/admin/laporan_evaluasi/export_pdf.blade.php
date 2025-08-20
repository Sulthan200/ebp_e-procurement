<!-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Evaluasi Penawaran</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .info {
            margin-bottom: 20px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            margin-top: 60px;
            width: 100%;
            text-align: right;
            font-size: 12px;
        }

        .signature p {
            margin-bottom: 60px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN EVALUASI PENAWARAN</h2>

    <div class="info">
        <strong>Dicetak:</strong> {{ now()->format('d-m-Y H:i') }}<br>

        @if (!empty($start_date) || !empty($end_date))
            <strong>Periode:</strong>
            {{ $start_date ? \Carbon\Carbon::parse($start_date)->format('d-m-Y') : '-' }}
            s/d
            {{ $end_date ? \Carbon\Carbon::parse($end_date)->format('d-m-Y') : '-' }}<br>
        @endif

        @if (!empty($status))
            <strong>Status:</strong>
            {{ $status === 'lolos' ? '✅ Lolos' : '❌ Tidak Lolos' }}<br>
        @endif

        @if (!empty($keyword))
            <strong>Kata Kunci:</strong> "{{ $keyword }}"
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tender</th>
                <th>Vendor</th>
                <th>Evaluasi Administratif</th>
                <th>Evaluasi Teknis</th>
                <th>Catatan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($evaluasiList as $evaluasi)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $evaluasi->tender->nama ?? '-' }}</td>
                    <td>{{ $evaluasi->vendor->company_name ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $evaluasi->evaluasi_administratif)) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $evaluasi->evaluasi_teknis)) }}</td>
                    <td>{{ $evaluasi->catatan_admin ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($evaluasi->created_at)->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data evaluasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <p>Mengetahui,</p>
        <p><strong>Admin Pengadaan</strong></p>
    </div>

</body>
</html> -->
