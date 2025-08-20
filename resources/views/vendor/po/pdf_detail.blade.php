<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order - {{ $po->kode_po }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
        }
        h2 {
            text-align: center;
            margin-bottom: 0;
        }
        p.periode {
            text-align: center;
            font-style: italic;
            margin-bottom: 20px;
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
        .section {
            margin-top: 20px;
        }
        .signature {
            margin-top: 60px;
            width: 100%;
            text-align: right;
        }
        .signature p {
            margin-bottom: 60px;
        }
    </style>
</head>
<body>

    <h2>DETAIL PURCHASE ORDER</h2>
    <p class="periode">Nomor: {{ $po->kode_po }}</p>

    <div class="section">
        <table>
            <tr>
                <th width="35%">Tanggal Terbit</th>
                <td>{{ \Carbon\Carbon::parse($po->tanggal_terbit)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th>Nama Tender</th>
                <td>{{ $po->penawaran->tender->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kode Tender</th>
                <td>{{ $po->penawaran->tender->kode_tender ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $po->penawaran->tender->kategori ?? '-' }}</td>
            </tr>
            <tr>
                <th>Divisi Peminta</th>
                <td>{{ $po->penawaran->tender->divisi_peminta ?? '-' }}</td>
            </tr>
            <tr>
                <th>Estimasi Anggaran</th>
                <td>Rp {{ number_format($po->penawaran->tender->nilai_estimasi, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Vendor</th>
                <td>{{ $po->penawaran->vendor->company_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Email Vendor</th>
                <td>{{ $po->penawaran->vendor->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kategori Vendor</th>
                <td>{{ $po->penawaran->vendor->category ?? '-' }}</td>
            </tr>
            <tr>
                <th>File Purchase Order</th>
                <td>{{ $po->file_po ? 'Terlampir (PDF)' : 'Tidak tersedia' }}</td>
            </tr>
        </table>
    </div>

    <div class="signature">
        <p>Mengetahui,</p>
        <p><strong>{{ $po->penawaran->vendor->company_name }}</strong></p>
    </div>

</body>
</html>
