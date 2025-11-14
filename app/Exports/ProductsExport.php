<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $products;

    public function __construct(Collection $products)
    {
        $this->products = $products;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->products;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'SKU',
            'Kategori',
            'Harga Beli',
            'Harga Jual',
            'Stok',
            'Total Terjual',
            'Deskripsi',
            'Tanggal Dibuat',
            'Tanggal Diperbarui',
        ];
    }

    /**
     * @param mixed $product
     * @return array
     */
    public function map($product): array
    {
        // Pastikan relasi 'category' sudah dimuat, dan jika tidak ada, gunakan default.
        $categoryName = optional($product->category)->name ?? 'Tidak ada kategori';

        // Jika 'total_sold' ada, gunakan nilainya. Jika tidak, gunakan stok saat ini atau 0.
        $totalSold = $product->total_sold ?? 0;

        return [
            $product->id,
            $product->name,
            $product->sku,
            $categoryName,
            $product->purchase_price,
            $product->sell_price,
            $product->stock,
            $totalSold,
            $product->description,
            $product->created_at,
            $product->updated_at,
        ];
    }
}
