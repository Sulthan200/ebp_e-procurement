<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Status Penawaran</title>
</head>
<body>
    <h3>📢 Status Penawaran Anda</h3>
    <p>Halo {{ $penawaran->vendor->company_name ?? 'Vendor' }},</p>

    <p>Penawaran Anda untuk tender <strong>{{ $penawaran->tender->nama }}</strong> telah diperbarui:</p>

    <ul>
        <li><strong>Status:</strong> {{ strtoupper($penawaran->status) }}</li>
        <li><strong>Nilai Teknis:</strong> {{ $penawaran->nilai_teknis ?? '-' }}</li>
        <li><strong>Nilai Harga:</strong> {{ $penawaran->nilai_harga ?? '-' }}</li>
        <li><strong>Total Nilai:</strong> {{ $penawaran->total_nilai ?? '-' }}</li>
    </ul>

    @if($penawaran->catatan)
        <p><strong>Catatan:</strong><br>{{ $penawaran->catatan }}</p>
    @endif

    <p>Terima kasih telah menggunakan sistem Sourcent e-Procurement.</p>
</body>
</html>
