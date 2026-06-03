@extends('layouts.app')

@section('title', $mode === 'create' ? 'Tambah Barang' : 'Edit Barang')
@section('page_title', $mode === 'create' ? 'Tambah Barang' : 'Edit Barang')
@section('page_subtitle', 'Isi data barang dengan lengkap. Stok bisa diperbarui otomatis dari menu keluar-masuk stok.')

@section('content')
<div class="content-card col-lg-8">
    <form method="POST" action="{{ $mode === 'create' ? route('barang.store') : route('barang.update', $barang) }}">
        @csrf
        @if($mode === 'edit') @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barang->kategori) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stok Awal / Stok Saat Ini</label>
            <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', $barang->stok ?? 0) }}" required>
            <div class="form-text">Setelah input data keluar-masuk, nilai ini akan mengikuti stok akhir.</div>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" min="0" step="0.01" value="{{ old('harga', $barang->harga ?? 0) }}" required>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection
