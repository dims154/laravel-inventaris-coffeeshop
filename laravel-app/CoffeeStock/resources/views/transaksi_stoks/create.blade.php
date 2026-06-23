@extends('layouts.app')

@section('title', 'Tambah Transaksi Stok')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Tambah Transaksi Stok</h3>
            <form action="{{ route('transaksi-stoks.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Bahan Baku</label>
                    <select name="bahan_baku_id" class="form-select">
                        <option value="">Pilih bahan baku</option>
                        @foreach($bahanBakus as $bahan)
                            <option value="{{ $bahan->id }}" {{ old('bahan_baku_id') == $bahan->id ? 'selected' : '' }}>{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis_transaksi" class="form-select">
                        <option value="masuk" {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('transaksi-stoks.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
