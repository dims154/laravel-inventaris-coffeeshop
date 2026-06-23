@extends('layouts.app')

@section('title', 'Detail Transaksi Stok')

@section('content')
    <div class="card">
        <div class="card-body">
            <h3>Detail Transaksi Stok</h3>
            <dl class="row">
                <dt class="col-sm-3">Bahan Baku</dt>
                <dd class="col-sm-9">{{ $transaksiStok->bahanBaku->nama_bahan }}</dd>

                <dt class="col-sm-3">Jenis Transaksi</dt>
                <dd class="col-sm-9">{{ ucfirst($transaksiStok->jenis_transaksi) }}</dd>

                <dt class="col-sm-3">Jumlah</dt>
                <dd class="col-sm-9">{{ $transaksiStok->jumlah }}</dd>

                <dt class="col-sm-3">Tanggal</dt>
                <dd class="col-sm-9">{{ $transaksiStok->tanggal }}</dd>

                <dt class="col-sm-3">Keterangan</dt>
                <dd class="col-sm-9">{{ $transaksiStok->keterangan }}</dd>

                <dt class="col-sm-3">Dibuat</dt>
                <dd class="col-sm-9">{{ $transaksiStok->created_at }}</dd>

                <dt class="col-sm-3">Diperbarui</dt>
                <dd class="col-sm-9">{{ $transaksiStok->updated_at }}</dd>
            </dl>
            <a href="{{ route('transaksi-stoks.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
