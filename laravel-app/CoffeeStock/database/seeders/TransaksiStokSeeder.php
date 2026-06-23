<?php

namespace Database\Seeders;

use App\Models\TransaksiStok;
use Illuminate\Database\Seeder;

class TransaksiStokSeeder extends Seeder
{
    public function run(): void
    {
        $transactions = [
            ['bahan_baku_id' => 1, 'jenis_transaksi' => 'masuk', 'jumlah' => 5, 'keterangan' => 'Restock kopi Arabika', 'tanggal' => now()->subDays(5)->toDateString()],
            ['bahan_baku_id' => 2, 'jenis_transaksi' => 'masuk', 'jumlah' => 10, 'keterangan' => 'Restock susu UHT', 'tanggal' => now()->subDays(4)->toDateString()],
            ['bahan_baku_id' => 3, 'jenis_transaksi' => 'keluar', 'jumlah' => 2, 'keterangan' => 'Penggunaan gula', 'tanggal' => now()->subDays(4)->toDateString()],
            ['bahan_baku_id' => 4, 'jenis_transaksi' => 'keluar', 'jumlah' => 1, 'keterangan' => 'Penggunaan syrup', 'tanggal' => now()->subDays(3)->toDateString()],
            ['bahan_baku_id' => 5, 'jenis_transaksi' => 'masuk', 'jumlah' => 7, 'keterangan' => 'Restock susu cokelat', 'tanggal' => now()->subDays(3)->toDateString()],
            ['bahan_baku_id' => 6, 'jenis_transaksi' => 'keluar', 'jumlah' => 3, 'keterangan' => 'Penggunaan espresso', 'tanggal' => now()->subDays(2)->toDateString()],
            ['bahan_baku_id' => 7, 'jenis_transaksi' => 'masuk', 'jumlah' => 8, 'keterangan' => 'Restock krimer', 'tanggal' => now()->subDays(2)->toDateString()],
            ['bahan_baku_id' => 8, 'jenis_transaksi' => 'keluar', 'jumlah' => 1, 'keterangan' => 'Penggunaan teh celup', 'tanggal' => now()->subDay()->toDateString()],
            ['bahan_baku_id' => 9, 'jenis_transaksi' => 'keluar', 'jumlah' => 1, 'keterangan' => 'Penggunaan madu', 'tanggal' => now()->subDay()->toDateString()],
            ['bahan_baku_id' => 10, 'jenis_transaksi' => 'masuk', 'jumlah' => 3, 'keterangan' => 'Restock air mineral', 'tanggal' => now()->toDateString()],
        ];

        foreach ($transactions as $transaction) {
            TransaksiStok::create($transaction);
        }
    }
}
