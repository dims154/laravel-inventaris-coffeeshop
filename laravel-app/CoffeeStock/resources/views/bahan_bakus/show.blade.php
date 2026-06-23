@extends('layouts.app')

@section('title', 'Detail Bahan Baku')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Detail Bahan Baku</h3>
            <dl class="row">
                <dt class="col-sm-3">Nama Bahan</dt>
                <dd class="col-sm-9">{{ $bahanBaku->nama_bahan }}</dd>

                <dt class="col-sm-3">Kategori</dt>
                <dd class="col-sm-9">{{ $bahanBaku->kategori }}</dd>

                <dt class="col-sm-3">Satuan</dt>
                <dd class="col-sm-9">{{ $bahanBaku->satuan }}</dd>

                <dt class="col-sm-3">Stok</dt>
                <dd class="col-sm-9">{{ $bahanBaku->stok }}</dd>

                <dt class="col-sm-3">Stok Minimum</dt>
                <dd class="col-sm-9">{{ $bahanBaku->stok_minimum }}</dd>

                <dt class="col-sm-3">Dibuat</dt>
                <dd class="col-sm-9">{{ $bahanBaku->created_at }}</dd>

                <dt class="col-sm-3">Diperbarui</dt>
                <dd class="col-sm-9">{{ $bahanBaku->updated_at }}</dd>
            </dl>
            <a href="{{ route('bahan-bakus.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
