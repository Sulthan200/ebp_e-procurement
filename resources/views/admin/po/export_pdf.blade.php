<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Purchase Order</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo img {
            height: 60px;
        }

        h2 {
            margin: 5px 0;
        }

        .info {
            margin-top: 10px;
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

<div class="logo">
    <img src="{{ public_path('storage/images/Logo Sourcent.png') }}" alt="Logo Perusahaan">
</div>

<div class="header">
    <h2>LAPORAN PURCHASE ORDER</h2>
    <p>Daftar PO yang telah diterbitkan</p>
</div>

<div class="info">
    <strong>Dicetak:</strong> {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}<br>
    @if(request('start_date') || request('end_date'))
        <strong>Periode:</strong>
        {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d-m-Y') : '-' }}
        s/d
        {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d-m-Y') : '-' }}
    @endif
</div>

<table>
    <thead>
    <tr>
        <th class="text-center">No</th>
        <th class="text-center">Nomor PO</th>
        <th class="text-center">Tanggal Terbit</th>
        <th>Nama Tender</th>
        <th>Vendor</th>
        <th>Email Vendor</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($poList as $po)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $po->kode_po }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($po->tanggal_terbit)->format('d-m-Y') }}</td>
            <td>{{ $po->penawaran->tender->nama ?? '-' }}</td>
            <td>{{ $po->penawaran->vendor->company_name ?? '-' }}</td>
            <td>{{ $po->penawaran->vendor->email ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data PO.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="signature">
    <p>Mengetahui,</p>
    <p><strong>Admin Pengadaan</strong></p>
</div>

</body>
</html>
