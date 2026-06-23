@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Riwayat Transaksi Stok</h3>
        <a href="{{ route('transaksi-stoks.create') }}" class="btn btn-primary">Tambah Transaksi</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bahan Baku</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiStoks as $transaksi)
                            <tr>
                                <td>{{ $transaksi->id }}</td>
                                <td>{{ $transaksi->bahanBaku->nama_bahan }}</td>
                                <td>{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                                <td>{{ $transaksi->jumlah }}</td>
                                <td>{{ $transaksi->tanggal }}</td>
                                <td>{{ $transaksi->keterangan }}</td>
                                <td>
                                    <a href="{{ route('transaksi-stoks.show', $transaksi) }}" class="btn btn-sm btn-info">Detail</a>
                                    <a href="{{ route('transaksi-stoks.edit', $transaksi) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('transaksi-stoks.destroy', $transaksi) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus transaksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $transaksiStoks->links() }}
        </div>
    </div>
@endsection
