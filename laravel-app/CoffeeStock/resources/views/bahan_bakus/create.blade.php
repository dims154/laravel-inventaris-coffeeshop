@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Tambah Bahan Baku</h3>
            <form action="{{ route('bahan-bakus.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="form-control" value="{{ old('nama_bahan') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', 0) }}">
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('bahan-bakus.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
