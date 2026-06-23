@extends('layouts.app')

@section('title', 'Edit Transaksi Stok')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Edit Transaksi Stok</h3>
            <form action="{{ route('transaksi-stoks.update', $transaksiStok) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Bahan Baku</label>
                    <select name="bahan_baku_id" class="form-select">
                        @foreach($bahanBakus as $bahan)
                            <option value="{{ $bahan->id }}" {{ old('bahan_baku_id', $transaksiStok->bahan_baku_id) == $bahan->id ? 'selected' : '' }}>{{ $bahan->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis_transaksi" class="form-select">
                        <option value="masuk" {{ old('jenis_transaksi', $transaksiStok->jenis_transaksi) == 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ old('jenis_transaksi', $transaksiStok->jenis_transaksi) == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $transaksiStok->jumlah) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $transaksiStok->tanggal) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control">{{ old('keterangan', $transaksiStok->keterangan) }}</textarea>
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('transaksi-stoks.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
