<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Faktur Penjualan - {{ $sale->id }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            padding: 0;
            font-size: 24px;
            color: #000;
        }
        .header p {
            margin: 0;
            font-size: 14px;
        }
        .invoice-details {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .invoice-details table {
            width: 100%;
        }
        .invoice-details table td {
            padding: 2px 0;
        }
        .invoice-details table .right-align {
            text-align: right;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            border: 1px solid #eee;
            padding: 8px;
            text-align: left;
        }
        .items-table th {
            background-color: #f4f4f4;
        }
        .total-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .total-section td {
            padding: 5px 0;
        }
        .total-section .label {
            text-align: right;
            font-weight: bold;
            padding-right: 10px;
        }
        .total-section .value {
            text-align: right;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Faktur -->
        <div class="header">
            <h1>Faktur Penjualan</h1>
            <p><strong>UD.MAYASARI</strong></p>
            <p>Desa Sitampang Kec.Batang</p>
            <p>Angkola. Kab.Tapsel</p>
            <p>Whatshap: 0813-6086-5002</p>
        </div>

        <!-- Detail Transaksi -->
        <div class="invoice-details">
            <table>
                <tr>
                    <td><strong>No. Transaksi:</strong></td>
                    <td class="right-align">{{ $sale->id }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal:</strong></td>
                    <td class="right-align">{{ $sale->transaction_date->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <td><strong>Kasir:</strong></td>
                    <td class="right-align">{{ $sale->user->name }}</td>
                </tr>
                <tr>
                    <td><strong>Metode Pembayaran:</strong></td>
                    <td class="right-align">{{ ucfirst($sale->payment_method) }}</td>
                </tr>
            </table>
        </div>

        <!-- Tabel Item Penjualan -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 20%; text-align: right;">Harga Satuan</th>
                    <th style="width: 20%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->saleItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item->price_at_sale, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($item->quantity * $item->price_at_sale, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Ringkasan Total -->
        <table class="total-section" style="width: 50%; float: right;">
            <tr>
                <td class="label">Total:</td>
                <td class="value">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Bayar:</td>
                <td class="value">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Kembali:</td>
                <td class="value">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
        <div style="clear: both;"></div>

        <!-- Catatan Kaki -->
        <div class="footer">
            <p>Terima kasih telah berbelanja.</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>
    </div>
</body>
</html>
