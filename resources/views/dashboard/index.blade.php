@extends('layouts.app')

@section('title', 'Dashboard - Fuzzy Restock')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Landing page sistem prediksi jumlah restock barang berbasis Fuzzy Mamdani.')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-box"></i></div>
            <div class="stat-value">{{ $totalBarang }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-stack"></i></div>
            <div class="stat-value">{{ $totalStok }}</div>
            <div class="stat-label">Total Stok Akhir</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-activity"></i></div>
            <div class="stat-value">{{ $totalKeluarBulanIni }}</div>
            <div class="stat-label">Penjualan Bulan Ini</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-cpu"></i></div>
            <div class="stat-value">{{ $totalPrediksi }}</div>
            <div class="stat-label">Total Prediksi</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="card-title-sm mb-0">Riwayat Prediksi Terbaru</h2>
                <a href="{{ route('prediksi.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Prediksi</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Periode</th>
                        <th>Penjualan</th>
                        <th>Stok</th>
                        <th>Restock</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($riwayatTerbaru as $item)
                        <tr>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $item->periode_bulan }}</td>
                            <td>{{ $item->penjualan }}</td>
                            <td>{{ $item->stok }}</td>
                            <td><span class="badge bg-success">{{ number_format($item->hasil_restock, 0) }} unit</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data prediksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Barang dengan Stok Terendah</h2>
            <div class="list-group list-group-flush">
                @forelse($barangStokRendah as $item)
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <strong>{{ $item->nama_barang }}</strong>
                            <div class="text-muted small">{{ $item->kategori }}</div>
                        </div>
                        <span class="badge-soft">{{ $item->stok }} unit</span>
                    </div>
                @empty
                    <div class="text-muted">Belum ada data barang.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
