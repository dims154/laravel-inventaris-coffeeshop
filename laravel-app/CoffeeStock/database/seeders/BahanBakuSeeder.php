<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_bahan' => 'Biji Kopi Arabika', 'kategori' => 'Kopi', 'satuan' => 'kg', 'stok' => 20, 'stok_minimum' => 5],
            ['nama_bahan' => 'Susu UHT', 'kategori' => 'Susu', 'satuan' => 'liter', 'stok' => 30, 'stok_minimum' => 8],
            ['nama_bahan' => 'Gula Aren', 'kategori' => 'Gula', 'satuan' => 'kg', 'stok' => 15, 'stok_minimum' => 5],
            ['nama_bahan' => 'Syrup Vanilla', 'kategori' => 'Syrup', 'satuan' => 'botol', 'stok' => 12, 'stok_minimum' => 3],
            ['nama_bahan' => 'Susu Cokelat', 'kategori' => 'Susu', 'satuan' => 'liter', 'stok' => 18, 'stok_minimum' => 5],
            ['nama_bahan' => 'Espresso Roast', 'kategori' => 'Kopi', 'satuan' => 'kg', 'stok' => 10, 'stok_minimum' => 4],
            ['nama_bahan' => 'Krimer', 'kategori' => 'Susu', 'satuan' => 'liter', 'stok' => 25, 'stok_minimum' => 7],
            ['nama_bahan' => 'Teh Celup', 'kategori' => 'Teh', 'satuan' => 'kotak', 'stok' => 8, 'stok_minimum' => 3],
            ['nama_bahan' => 'Madu', 'kategori' => 'Pemanis', 'satuan' => 'botol', 'stok' => 9, 'stok_minimum' => 2],
            ['nama_bahan' => 'Air Mineral', 'kategori' => 'Air', 'satuan' => 'galon', 'stok' => 5, 'stok_minimum' => 2],
        ];

        foreach ($items as $item) {
            BahanBaku::create($item);
        }
    }
}
