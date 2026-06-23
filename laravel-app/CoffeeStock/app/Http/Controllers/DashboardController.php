<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\TransaksiStok;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBahanBaku = BahanBaku::count();
        $totalMasuk = TransaksiStok::where('jenis_transaksi', 'masuk')->sum('jumlah');
        $totalKeluar = TransaksiStok::where('jenis_transaksi', 'keluar')->sum('jumlah');
        $stokMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->count();
        $bahanMenipis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get();
        $recentTransactions = TransaksiStok::with('bahanBaku')->latest()->limit(10)->get();

        return view('dashboard.index', compact(
            'totalBahanBaku',
            'totalMasuk',
            'totalKeluar',
            'stokMenipis',
            'bahanMenipis',
            'recentTransactions'
        ));
    }
}
