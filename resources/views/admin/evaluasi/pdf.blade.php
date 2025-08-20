<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Evaluasi Tender</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        h2 { text-align: center; margin-top: 10px; }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .logo {
            width: 80px;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature {
            text-align: right;
            font-size: 12px;
        }
        .qr {
            width: 80px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <img src="{{ public_path('storage/images/logo-company.png') }}" alt="Logo" class="logo">
        <div style="text-align: right; font-size: 11px;">
            Dicetak pada: {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <h2>Laporan Evaluasi Tender: {{ $penawarans->first()->tender->nama }}</h2>

    {{-- Table --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Vendor</th>
                <th>Nilai Teknis</th>
                <th>Nilai Harga</th>
                <th>Total Nilai</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penawarans as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->vendor->company_name }}</td>
                <td>{{ $p->nilai_teknis }}</td>
                <td>{{ $p->nilai_harga }}</td>
                <td>{{ $p->total_nilai }}</td>
                <td>{{ strtoupper($p->status) }}</td>
                <td>{{ $p->catatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <p><strong>Kepala Pengadaan</strong></p>
            <br><br><br>
            <p><u>Nama Pejabat</u></p>
            <p>NIP: 1234567890</p>
        </div>

        <div>
            <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://sourcent.test/verify/evaluasi/{{ $penawarans->first()->tender_id }}&size=100x100" alt="QR Code" class="qr">
            <p style="font-size: 10px; text-align: center;">QR Validasi</p>
        </div>
    </div>

</body>
</html>
