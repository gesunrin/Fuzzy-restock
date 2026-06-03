@extends('layouts.app')

@section('title', 'Riwayat Prediksi')
@section('page_title', 'Riwayat Prediksi')
@section('page_subtitle', 'Daftar hasil prediksi restock yang pernah dihitung dan disimpan oleh sistem.')

@section('content')
<div class="content-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input type="text" name="q" class="form-control" value="{{ $keyword }}" placeholder="Cari nama barang"></div>
        <div class="col-md-4"><input type="month" name="periode" class="form-control" value="{{ $periode }}"></div>
        <div class="col-md-3"><button class="btn btn-primary w-100">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Periode</th>
                <th>Barang</th>
                <th>Penjualan</th>
                <th>Stok</th>
                <th>Hasil Restock</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($riwayat as $item)
                <tr>
                    <td>{{ $loop->iteration + ($riwayat->currentPage() - 1) * $riwayat->perPage() }}</td>
                    <td>{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->periode_bulan }}</td>
                    <td><strong>{{ $item->barang->nama_barang ?? '-' }}</strong></td>
                    <td>{{ $item->penjualan }}</td>
                    <td>{{ $item->stok }}</td>
                    <td><span class="badge bg-success">{{ number_format($item->hasil_restock, 0) }} unit</span></td>
                    <td class="text-end">
                        <a href="{{ route('riwayat.show', $item) }}" class="btn btn-primary btn-sm">Detail</a>
                        <form action="{{ route('riwayat.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus riwayat ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada riwayat prediksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $riwayat->links() }}
</div>
@endsection
