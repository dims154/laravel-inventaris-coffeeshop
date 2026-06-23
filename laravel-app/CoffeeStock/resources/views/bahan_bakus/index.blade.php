@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Bahan Baku</h3>
        <a href="{{ route('bahan-bakus.create') }}" class="btn btn-primary">Tambah Bahan Baku</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Bahan</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bahanBakus as $bahan)
                            <tr>
                                <td>{{ $bahan->id }}</td>
                                <td>{{ $bahan->nama_bahan }}</td>
                                <td>{{ $bahan->kategori }}</td>
                                <td>{{ $bahan->satuan }}</td>
                                <td>{{ $bahan->stok }}</td>
                                <td>{{ $bahan->stok_minimum }}</td>
                                <td>
                                    <a href="{{ route('bahan-bakus.show', $bahan) }}" class="btn btn-sm btn-info">Detail</a>
                                    <a href="{{ route('bahan-bakus.edit', $bahan) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('bahan-bakus.destroy', $bahan) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus bahan baku ini?');">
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

            {{ $bahanBakus->links() }}
        </div>
    </div>
@endsection
