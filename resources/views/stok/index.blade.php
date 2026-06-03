@extends('layouts.app')

@section('title', 'Keluar Masuk Stok')
@section('page_title', 'Tracking Keluar-Masuk Stok')
@section('page_subtitle', 'Setiap input akan menjadi baris riwayat baru. Stok awal otomatis dari stok terakhir, barang keluar dipakai sebagai penjualan, dan stok akhir dipakai sebagai variabel stok.')

@section('content')
<div class="content-card">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="month" name="periode" class="form-control" value="{{ $periode }}">
            <button class="btn btn-primary">Filter</button>
        </form>
        <a href="{{ route('stok.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Input Keluar-Masuk</a>
    </div>

    <div class="alert alert-light border">
        Data ini bersifat <strong>tracking/history</strong>, jadi input baru tidak mengganti data lama. Untuk prediksi, sistem otomatis mengambil <strong>barang keluar pada bulan yang dipilih</strong> sebagai penjualan dan <strong>stok akhir terbaru</strong> sebagai stok.
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Periode</th>
                <th>Barang</th>
                <th>Stok Awal</th>
                <th>Masuk</th>
                <th>Keluar/Penjualan</th>
                <th>Stok Akhir</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($stokPeriode as $item)
                <tr>
                    <td>{{ $loop->iteration + ($stokPeriode->currentPage() - 1) * $stokPeriode->perPage() }}</td>
                    <td>{{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}</td>
                    <td>{{ $item->periode_bulan }}</td>
                    <td><strong>{{ $item->barang->nama_barang ?? '-' }}</strong></td>
                    <td>{{ $item->stok_awal }}</td>
                    <td>{{ $item->barang_masuk }}</td>
                    <td>{{ $item->barang_keluar }}</td>
                    <td><span class="badge bg-primary">{{ $item->stok_akhir }}</span></td>
                    <td class="text-end">
                        <form action="{{ route('stok.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data tracking ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data stok periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $stokPeriode->links() }}
</div>
@endsection
