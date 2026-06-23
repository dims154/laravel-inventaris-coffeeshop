<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBahanBakuRequest;
use App\Http\Requests\UpdateBahanBakuRequest;
use App\Models\BahanBaku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BahanBakuController extends Controller
{
    public function index(): View
    {
        $bahanBakus = BahanBaku::orderBy('nama_bahan')->paginate(10);

        return view('bahan_bakus.index', compact('bahanBakus'));
    }

    public function create(): View
    {
        return view('bahan_bakus.create');
    }

    public function store(StoreBahanBakuRequest $request): RedirectResponse
    {
        BahanBaku::create($request->validated());

        return redirect()->route('bahan-bakus.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function show(BahanBaku $bahanBaku): View
    {
        return view('bahan_bakus.show', compact('bahanBaku'));
    }

    public function edit(BahanBaku $bahanBaku): View
    {
        return view('bahan_bakus.edit', compact('bahanBaku'));
    }

    public function update(UpdateBahanBakuRequest $request, BahanBaku $bahanBaku): RedirectResponse
    {
        $bahanBaku->update($request->validated());

        return redirect()->route('bahan-bakus.index')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku): RedirectResponse
    {
        $bahanBaku->delete();

        return redirect()->route('bahan-bakus.index')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
