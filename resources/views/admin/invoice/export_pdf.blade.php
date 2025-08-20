<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        h2 { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        td { padding: 5px 0; }
    </style>
</head>
<body>
    <h2>Invoice</h2>
    <table>
        <tr>
            <td><strong>Kode Invoice</strong></td>
            <td>: {{ $invoice->kode_invoice }}</td>
        </tr>
        <tr>
            <td><strong>Nama Tender</strong></td>
            <td>: {{ $invoice->purchaseOrder->penawaran->tender->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Invoice</strong></td>
            <td>: {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td>: Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>: {{ ucfirst($invoice->status) }}</td>
        </tr>
    </table>
</body>
</html>
