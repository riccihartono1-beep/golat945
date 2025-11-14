<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan #{{ $sale->id }}</title>
    <style>
        /* CSS for optimal thermal printing */
        body {
            font-family: 'monospace', 'Courier New', Courier, monospace; /* Monospace font for clarity */
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #000;
            font-size: 12px; /* Ukuran font dasar untuk mensimulasikan Font A (12x24 dots) */
            line-height: 1.2;
            width: 200px; /* Content width adjusted for 58mm printer (approx. 200-210px) */
            box-sizing: border-box; /* Ensure padding and border are included in width */
            overflow: hidden; /* Prevent scrollbars that could trigger blank pages */
            font-weight: bold; /* Membuat semua teks tebal secara default */
        }

        .receipt-container {
            width: 100%; /* Container will take full body width */
            padding: 5px; /* Slight padding inside the receipt */
            box-sizing: border-box;
        }

        .header, .footer {
            text-align: center;
            margin-bottom: 5px;
        }

        .header h1 {
            font-size: 16px; /* Disesuaikan untuk Font A */
            margin: 0 0 2px 0;
        }

        .header p {
            margin: 0;
            font-size: 10px; /* Disesuaikan untuk Font A */
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .item-table th, .item-table td {
            padding: 2px 0;
            vertical-align: top;
            font-size: 12px; /* Disesuaikan untuk Font A */
        }

        .item-table th {
            text-align: left;
            border-bottom: 1px dashed #000;
        }

        /* Column width adjustments for item table */
        /* First column for product name and price */
        /* Second column for Qty */
        .item-table td:nth-child(2) {
            width: 25%; /* Fixed width for Qty column */
            text-align: center;
        }

        .item-price {
            display: block; /* Make price on a new line */
            text-align: right; /* Shift price to the right within the same cell */
            font-size: 11px; /* Disesuaikan untuk Font A */
            margin-top: 2px; /* Slight spacing from product name */
        }

        .total-section {
            margin-top: 5px;
            text-align: left;
            font-size: 12px; /* Disesuaikan untuk Font A */
        }

        .total-row {
            margin-bottom: 3px; /* Slight spacing between each total row */
            display: block; /* Ensure this row is a block to be aligned by text-align */
        }

        .total-row span {
            font-size: 12px; /* Disesuaikan untuk Font A */
            display: inline; /* Keep label inline with nominal */
        }

        .total-row strong {
            font-size: 13px; /* Total and change slightly larger */
            display: inline; /* Keep nominal inline with label */
        }

        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Media print query to control printing behavior */
        @media print {
            html, body {
                width: 200px; /* Ensure fixed width when printed */
                overflow: hidden; /* Very important to prevent blank pages */
            }
            @page {
                size: auto; /* Auto page size according to content */
                margin: 0; /* Remove all default printer margins */
            }
            body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact; /* To ensure background colors are printed if any */
                print-color-adjust: exact;
            }
            /* Hide elements not needed for printing (e.g., buttons) */
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Goklat</h1>
            <p>Jl. Stn. Mohd. Arif</p>
            <p>Depan UMTS</p>
        </div>

        <div class="divider"></div>

        <p><strong>Tanggal:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Transaksi ID:</strong> {{ $sale->id }}</p>
        <p><strong>Kasir:</strong> {{ $sale->user->name ?? 'N/A' }}</p>

        <div class="divider"></div>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Deskripsi Produk</th>
                    <th class="text-center">Qty</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalQuantity = 0; // Initialize total quantity
                @endphp
                @foreach ($sale->saleItems as $item)
                    <tr>
                        <td>
                            {{ $item->product->name ?? 'Produk Dihapus' }}
                            <span class="item-price">Rp{{ number_format($item->price_at_sale, 0, ',', '.') }}</span>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                    </tr>
                    @php
                        $totalQuantity += $item->quantity; // Add item quantity to total
                    @endphp
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="total-section">
            {{-- PERUBAHAN DI SINI: Menambahkan baris Total Qty --}}
            <div class="total-row">
                <span>Total Qty:</span>
                <strong>{{ $totalQuantity }}</strong>
            </div>
            <div class="total-row">
                <span>Total:</span>
                <strong>Rp{{ number_format($sale->total_amount, 0, ',', '.') }}</strong>
            </div>
            
            <div class="total-row">
                <span>Bayar:</span>
                <strong>Rp{{ number_format($sale->paid_amount, 0, ',', '.') }}</strong>
            </div>
            <div class="total-row">
                <span>Kembali:</span>
                <strong>Rp{{ number_format($sale->change_amount, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="divider"></div>

        <div class="footer">
            <p>Metode Pembayaran: {{ $sale->payment_method }}</p>
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>-- Layanan Pelanggan --</p>
            <p>Whatshap: 0822-7764-7548</p>
        </div>
    </div>

    <script>
        // Call print function when page loads
        window.onload = function() {
            window.print();
            // Optional: Close window after printing (depends on browser and settings)
            // setTimeout(function() {
            //     window.close();
            // }, 1000); // Give a little time for print dialog to appear
        };
    </script>
</body>
</html>
