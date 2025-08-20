<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Tender - {{ $vendor->company_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }
        h2 {
            margin: 0 0 5px;
        }
        small {
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>📜 Riwayat Aktivitas Vendor</h2>
    <small><strong>Perusahaan:</strong> {{ $vendor->company_name }}</small><br>
    <small><strong>Email:</strong> {{ $vendor->email }}</small><br>
    <small><strong>Dicetak pada:</strong> {{ now()->format('d-m-Y H:i') }}</small>

    @if ($vendor->penawaran->isEmpty())
        <p style="margin-top: 20px;">⚠️ Vendor ini belum mengikuti tender apapun.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Nama Tender</th>
                    <th style="width: 15%;">Kategori</th>
                    <th style="width: 15%;">Batas Akhir</th>
                    <th style="width: 20%;">Harga Penawaran</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vendor->penawaran as $i => $penawaran)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $penawaran->tender->nama ?? '-' }}</td>
                        <td>{{ $penawaran->tender->kategori ?? '-' }}</td>
                        <td>{{ $penawaran->tender->batas_akhir ? \Carbon\Carbon::parse($penawaran->tender->batas_akhir)->format('d-m-Y') : '-' }}</td>
                        <td>Rp {{ number_format($penawaran->harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($penawaran->status === 'diterima')
                                Diterima
                            @elseif ($penawaran->status === 'ditolak')
                                Ditolak
                            @else
                                Belum Diproses
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
