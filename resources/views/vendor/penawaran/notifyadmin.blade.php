<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Penawaran Baru</title>
</head>
<body>
    <h3>📥 Penawaran Baru Diterima</h3>
    <p>Vendor <strong>{{ $penawaran->vendor->company_name ?? 'Nama Vendor' }}</strong> telah mengirim penawaran.</p>

    <ul>
        <li><strong>Tender:</strong> {{ $penawaran->tender->nama }}</li>
        <li><strong>Tanggal Kirim:</strong> {{ $penawaran->created_at->format('d M Y H:i') }}</li>
    </ul>

    <p>Silakan login sebagai admin untuk melakukan review penawaran.</p>

    <p>— Sistem E-Procurement</p>
</body>
</html>
