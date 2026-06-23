<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiStokRequest;
use App\Http\Requests\UpdateTransaksiStokRequest;
use App\Models\BahanBaku;
use App\Models\TransaksiStok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiStokController extends Controller
{
    public function index(): View
    {
        $transaksiStoks = TransaksiStok::with('bahanBaku')->latest()->paginate(10);

        return view('transaksi_stoks.index', compact('transaksiStoks'));
    }

    public function create(): View
    {
        $bahanBakus = BahanBaku::orderBy('nama_bahan')->get();

        return view('transaksi_stoks.create', compact('bahanBakus'));
    }

    public function store(StoreTransaksiStokRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $bahanBaku = BahanBaku::findOrFail($data['bahan_baku_id']);

        if ($data['jenis_transaksi'] === 'masuk') {
            $bahanBaku->increment('stok', $data['jumlah']);
        } else {
            $bahanBaku->decrement('stok', $data['jumlah']);
        }

        TransaksiStok::create($data);

        return redirect()->route('transaksi-stoks.index')->with('success', 'Transaksi stok berhasil disimpan.');
    }

    public function show(TransaksiStok $transaksiStok): View
    {
        $transaksiStok->load('bahanBaku');

        return view('transaksi_stoks.show', compact('transaksiStok'));
    }

    public function edit(TransaksiStok $transaksiStok): View
    {
        $bahanBakus = BahanBaku::orderBy('nama_bahan')->get();

        return view('transaksi_stoks.edit', compact('transaksiStok', 'bahanBakus'));
    }

    public function update(UpdateTransaksiStokRequest $request, TransaksiStok $transaksiStok): RedirectResponse
    {
        $data = $request->validated();

        if ($transaksiStok->jenis_transaksi === 'masuk') {
            $transaksiStok->bahanBaku->decrement('stok', $transaksiStok->jumlah);
        } else {
            $transaksiStok->bahanBaku->increment('stok', $transaksiStok->jumlah);
        }

        $bahanBaku = BahanBaku::findOrFail($data['bahan_baku_id']);

        if ($data['jenis_transaksi'] === 'masuk') {
            $bahanBaku->increment('stok', $data['jumlah']);
        } else {
            $bahanBaku->decrement('stok', $data['jumlah']);
        }

        $transaksiStok->update($data);

        return redirect()->route('transaksi-stoks.index')->with('success', 'Transaksi stok berhasil diperbarui.');
    }

    public function destroy(TransaksiStok $transaksiStok): RedirectResponse
    {
        if ($transaksiStok->jenis_transaksi === 'masuk') {
            $transaksiStok->bahanBaku->decrement('stok', $transaksiStok->jumlah);
        } else {
            $transaksiStok->bahanBaku->increment('stok', $transaksiStok->jumlah);
        }

        $transaksiStok->delete();

        return redirect()->route('transaksi-stoks.index')->with('success', 'Transaksi stok berhasil dihapus.');
    }
}
