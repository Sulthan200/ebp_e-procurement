<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice PDF</title>
    <style>
        body { font-family: sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 6px; vertical-align: top; }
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
            <td><strong>Vendor</strong></td>
            <td>: {{ $invoice->purchaseOrder->penawaran->vendor->company_name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Nomor PO</strong></td>
            <td>: {{ $invoice->purchaseOrder->kode_po }}</td>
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
