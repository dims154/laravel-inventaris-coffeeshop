@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Edit Bahan Baku</h3>
            <form action="{{ route('bahan-bakus.update', $bahanBaku) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="form-control" value="{{ old('nama_bahan', $bahanBaku->nama_bahan) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $bahanBaku->kategori) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $bahanBaku->satuan) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $bahanBaku->stok) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', $bahanBaku->stok_minimum) }}">
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('bahan-bakus.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
