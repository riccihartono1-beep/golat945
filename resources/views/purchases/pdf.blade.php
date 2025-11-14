<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Pembelian #{{ $purchase->id }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 2cm;
            font-size: 12px;
        }
        .header, .footer {
            width: 100%;
            text-align: center;
            position: fixed;
        }
        .header {
            top: 0cm;
        }
        .footer {
            bottom: 0cm;
        }
        .page-break {
            page-break-after: always;
        }
        .container {
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        .details, .signature {
            margin-bottom: 20px;
        }
        .details p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-transform: uppercase;
        }
        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
        }
        .signature-area {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            text-align: center;
        }
        .signature-box {
            width: 30%;
        }
        .signature-line {
            border-bottom: 1px solid #000;
            margin-top: 50px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Faktur Pembelian</h2>
        <hr>
    </div>

    <div class="container">
        <h1>Detail Transaksi Pembelian</h1>

        <div class="details">
            <p><strong>ID Transaksi:</strong> {{ $purchase->id }}</p>
            <p><strong>Tanggal Pembelian:</strong> {{ $purchase->purchase_date->Format('d M Y, H:i') }}</p>
            <p><strong>Nama Pemasok:</strong> {{ $purchase->supplier_name ?? 'N/A' }}</p>
            <p><strong>Dicatat Oleh:</strong> {{ $purchase->user->name }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kuantitas</th>
                    <th>Harga Beli Satuan</th>
                    <th>Harga Jual</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchase->purchaseItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->purchase_price_at_time, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->selling_price_at_time ?? 0, 0, ',', '.') }}</td> 
                        <td>Rp {{ number_format($item->quantity * $item->purchase_price_at_time, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total Jumlah: Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}
        </div>

        <div class="signature">
            <div class="signature-area">
                <div class="signature-box">
                    Mengetahui,
                    <br><br><br>
                    <div class="signature-line">
                        {{ $purchase->user->name }}
                    </div>
                    (Admin)
                </div>
            </div>
        </div>

    </div>

</body>
</html>
