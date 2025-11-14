<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; // Untuk memformat setiap baris
use Carbon\Carbon;

class SalesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;
    protected $search;

    public function __construct($startDate = null, $endDate = null, $search = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
    }

    public function collection()
    {
        $query = Sale::with('user', 'saleItems.product');

        // Terapkan filter tanggal
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        // Terapkan filter pencarian
        if ($this->search) {
            $query->where('id', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Tanggal',
            'Kasir',
            'Nama Produk',
            'SKU Produk',
            'Jumlah',
            'Harga Jual Satuan',
            'Harga Beli Satuan',
            'Keuntungan per Item',
            'Subtotal Item',
            'Total Transaksi',
            'Total Keuntungan Transaksi',
        ];
    }

    /**
     * Map data untuk setiap baris.
     * Ini akan membuat satu baris per sale item, dan menambahkan total keuntungan transaksi di baris terakhir setiap transaksi.
     *
     * @param mixed $sale
     * @return array
     */
    public function map($sale): array
    {
        $rows = [];
        $totalProfitPerSale = 0;

        foreach ($sale->saleItems as $item) {
            $profitPerItem = ($item->price_at_sale - ($item->product->purchase_price ?? 0)) * $item->quantity;
            $totalProfitPerSale += $profitPerItem;

            $rows[] = [
                $sale->id,
                $sale->created_at->format('d/m/Y H:i'),
                $sale->user->name ?? 'N/A',
                $item->product->name ?? 'Produk Dihapus',
                $item->product->sku ?? 'N/A',
                $item->quantity,
                $item->price_at_sale,
                $item->product->purchase_price ?? 0,
                $profitPerItem,
                $item->quantity * $item->price_at_sale,
                $sale->total_amount,
                '', // Kolom ini akan diisi di baris terakhir transaksi
            ];
        }

        // Tambahkan baris untuk total keuntungan transaksi di akhir setiap transaksi
        // Ini akan muncul sebagai baris terpisah setelah semua item transaksi
        $rows[] = [
            '', '', '', '', '', '', '', '', '', '',
            'Total Keuntungan Transaksi ' . $sale->id . ':',
            $totalProfitPerSale,
        ];

        return $rows;
    }
}
