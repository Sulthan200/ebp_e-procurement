<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Penerbitan Purchase Order</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            padding: 40px;
            line-height: 1.6;
        }

        .letter-container {
            border: 1px solid #ccc;
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            height: 80px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h2 {
            margin: 10px 0 5px;
            font-size: 22px;
        }

        .header p {
            margin: 0;
            font-size: 14px;
        }

        .content {
            margin-top: 30px;
        }

        .footer {
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <div class="letter-container">
        <div class="logo">
            <img src="{{ public_path('storage/images/Logo Sourcent.png') }}" alt="Logo Sourcent">
        </div>

        <div class="header">
            <h2>SURAT PEMBERITAHUAN PURCHASE ORDER</h2>
            <p>E-Procurement - Sourcent</p>
        </div>

        <div class="content">
            <p>Kepada Yth,</p>
            <p><strong>{{ $po->penawaran->vendor->company_name }}</strong></p>

            <p>Dengan hormat,</p>

            <p>
                Bersama surat ini kami sampaikan bahwa <strong>Purchase Order (PO)</strong> untuk tender
                <strong>"{{ $po->penawaran->tender->nama }}"</strong> telah diterbitkan secara resmi melalui sistem E-Procurement kami.
            </p>

            <p>
                <strong>Detail PO:</strong><br>
                Nomor PO: <strong>{{ $po->kode_po }}</strong><br>
                Tanggal Terbit: <strong>{{ \Carbon\Carbon::parse($po->tanggal_terbit)->translatedFormat('d F Y') }}</strong>
            </p>

            <p>
                Silakan login ke sistem untuk melihat dan mengunduh dokumen PO Anda melalui halaman Purchase Order.
            </p>
        </div>

        <div class="footer">
            <p>Hormat kami,</p>
            <p><strong>Tim E-Procurement<br>Sourcent</strong></p>
        </div>
    </div>
</body>
</html>
