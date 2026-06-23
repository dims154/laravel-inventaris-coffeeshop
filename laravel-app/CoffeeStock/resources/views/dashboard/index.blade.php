@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4"><i class="fas fa-chart-line me-2" style="color: #6f42c1;"></i>Dashboard Analytics</h3>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: #ffffff;">Total Bahan Baku</p>
                            <h3 class="mb-0" style="color: #6f42c1;">{{ $totalBahanBaku }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #6f42c1; opacity: 0.3;">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: #ffffff;">Transaksi Masuk</p>
                            <h3 class="mb-0" style="color: #17a254;">{{ $totalMasuk }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #17a254; opacity: 0.3;">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: #ffffff;">Transaksi Keluar</p>
                            <h3 class="mb-0" style="color: #dc3545;">{{ $totalKeluar }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #dc3545; opacity: 0.3;">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="color: #ffffff;">Stok Menipis</p>
                            <h3 class="mb-0" style="color: #ffc107;">{{ $stokMenipis }}</h3>
                        </div>
                        <div style="font-size: 2rem; color: #ffc107; opacity: 0.3;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts Section -->
    <div class="card mb-4 border-0">
        <div class="card-header border-0" style="background-color: rgba(220, 53, 69, 0.1);">
            <h5 class="mb-0"><i class="fas fa-bell me-2" style="color: #dc3545;"></i>Peringatan Stok Menipis</h5>
        </div>
        <div class="card-body">
            @if($bahanMenipis->isEmpty())
                <p class="text-muted mb-0"><i class="fas fa-check-circle me-2" style="color: #17a254;"></i>Tidak ada bahan baku yang mendekati stok minimum.</p>
            @else
                <div class="list-group list-group-flush">
                    @foreach($bahanMenipis as $item)
                        <div class="list-group-item bg-transparent border-bottom" style="border-color: #333;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $item->nama_bahan }}</h6>
                                    <small class="text-muted">Kategori: {{ $item->kategori }}</small>
                                </div>
                                <div class="text-end">
                                    <div class="badge" style="background-color: rgba(220, 53, 69, 0.2); color: #f87171;">
                                        Stok: {{ $item->stok }} {{ $item->satuan }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="card border-0">
        <div class="card-header border-0" style="background-color: rgba(111, 66, 193, 0.1);">
            <h5 class="mb-0"><i class="fas fa-history me-2" style="color: #6f42c1;"></i>Riwayat Transaksi Terbaru</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Jenis Transaksi</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaksi)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #6f42c1; margin-right: 10px;"></div>
                                        {{ $transaksi->bahanBaku->nama_bahan }}
                                    </div>
                                </td>
                                <td>
                                    @if($transaksi->jenis_transaksi === 'masuk')
                                        <span class="badge" style="background-color: rgba(23, 162, 84, 0.2); color: #86efac;">
                                            <i class="fas fa-arrow-down me-1"></i>Masuk
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: rgba(220, 53, 69, 0.2); color: #f87171;">
                                            <i class="fas fa-arrow-up me-1"></i>Keluar
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $transaksi->jumlah }} {{ $transaksi->bahanBaku->satuan }}</td>
                                <td><small class="text-muted">{{ $transaksi->tanggal }}</small></td>
                                <td><small class="text-muted">{{ $transaksi->keterangan ?? '-' }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox me-2"></i>Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
