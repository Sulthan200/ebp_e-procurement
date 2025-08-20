<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tender Gagal</title>
</head>
<body>
    <h2>⚠️ Informasi Tender Gagal</h2>

    <p>Yth. {{ $vendor->company_name }},</p>

    <p>Dengan hormat, kami informasikan bahwa tender dengan rincian berikut telah dinyatakan gagal:</p>

    <ul>
        <li><strong>Nama Tender:</strong> {{ $tender->nama }}</li>
        <li><strong>Kode Tender:</strong> {{ $tender->kode_tender }}</li>
        <li><strong>Batas Akhir:</strong> {{ \Carbon\Carbon::parse($tender->batas_akhir)->format('d M Y') }}</li>
    </ul>

    <p>Hal ini dapat terjadi karena tidak ada vendor yang mengirim penawaran atau alasan teknis lainnya.</p>

    <p>Silakan hubungi tim pengadaan kami untuk informasi lebih lanjut.</p>

    <p>Terima kasih.</p>

    <br>
    <p>Salam,</p>
    <p><strong>Tim Pengadaan</strong><br>Sourcent</p>
</body>
</html>
