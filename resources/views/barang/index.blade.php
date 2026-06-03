@extends('layouts.app')

@section('title', 'Data Barang')
@section('page_title', 'Data Barang')
@section('page_subtitle', 'Kelola master data barang yang akan diprediksi jumlah restock-nya.')

@section('content')
<div class="content-card">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form class="d-flex gap-2" method="GET">
            <input type="text" class="form-control" name="q" value="{{ $keyword }}" placeholder="Cari barang/kategori">
            <button class="btn btn-primary">Cari</button>
        </form>
        <a href="{{ route('barang.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok Akhir</th>
                <th>Harga</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($barang as $item)
                <tr>
                    <td>{{ $loop->iteration + ($barang->currentPage() - 1) * $barang->perPage() }}</td>
                    <td><strong>{{ $item->nama_barang }}</strong></td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <a href="{{ route('barang.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('barang.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data barang.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $barang->links() }}
</div>
@endsection
