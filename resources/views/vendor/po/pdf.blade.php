<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Purchase Order</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.5; }
        .kop {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop img { height: 60px; }
        .judul { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; margin-bottom: 10px; }
        .info-table td { padding: 2px 4px; vertical-align: top; }
        .barang-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .barang-table th, .barang-table td { border: 1px solid #000; padding: 6px; text-align: center; }
        .catatan { margin-top: 15px; }
        .signature { margin-top: 50px; text-align: right; }
        .signature p { margin-bottom: 60px; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
@foreach ($poList as $po)
    <div class="kop">
        <img src="{{ public_path('storage/images/Logo Sourcent.png') }}" width="100">
        <h2>PT. Sourcent E-Procurement</h2>
        <p>Jl. Proyek Mahasiswa No.1, Kampus XYZ</p>
    </div>

    <div class="judul">PURCHASE ORDER</div>

    <table class="info-table">
        <tr>
            <td><strong>Nomor</strong></td>
            <td>: {{ $po->kode_po }}</td>
            <td style="text-align: right;"><strong>Tanggal</strong>: {{ \Carbon\Carbon::parse($po->tanggal_terbit)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>Hal</strong></td>
            <td colspan="2">: Pemesanan Barang Tender "{{ $po->penawaran->tender->nama ?? '-' }}"</td>
        </tr>
    </table>

    <p><strong>Kepada:</strong><br>
        {{ $po->penawaran->vendor->company_name ?? '-' }}<br>
        {{ $po->penawaran->vendor->address ?? '-' }}<br>
        Up. {{ $po->penawaran->vendor->username ?? '-' }}
    </p>

    <p>Bersama ini kami sampaikan pesanan barang:</p>

    <table class="barang-table">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Tipe</th>
                <th>Satuan</th>
                <th>Jumlah / Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $po->penawaran->tender->nama ?? '-' }}</td>
                <td>Barang/Jasa</td>
                <td>Unit</td>
                <td>Rp {{ number_format($po->penawaran->tender->nilai_estimasi ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="catatan">
        <strong>Catatan:</strong>
        <ul>
            <li>Harga sudah termasuk PPN</li>
            <li>Pengiriman sesuai dengan kebutuhan</li>
            <li>Nomor PO harap dicantumkan pada surat jalan</li>
        </ul>
    </div>

    <div class="signature">
        <p>Hormat kami,</p>
        <p><strong>Tim Sourcent</strong></p>
    </div>

    @if (!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>
