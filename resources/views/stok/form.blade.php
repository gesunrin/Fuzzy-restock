@extends('layouts.app')

@section('title', 'Input Keluar-Masuk Stok')
@section('page_title', 'Input Keluar-Masuk Stok')
@section('page_subtitle', 'Form ini hanya mengisi barang masuk dan barang keluar. Stok awal otomatis diambil dari stok terakhir barang.')

@section('content')
<div class="content-card col-lg-8">
    <form method="POST" action="{{ route('stok.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tanggal Transaksi</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $stok->tanggal ? \Illuminate\Support\Carbon::parse($stok->tanggal)->format('Y-m-d') : now()->toDateString()) }}" required>
            <div class="form-text">Periode bulan akan dibuat otomatis dari tanggal ini.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Barang</label>
            <select name="id_barang" id="id_barang" class="form-select" required>
                <option value="" data-stok="0">Pilih barang</option>
                @foreach($barang as $item)
                    <option value="{{ $item->id_barang }}" data-stok="{{ $item->stok }}" @selected(old('id_barang') == $item->id_barang)>
                        {{ $item->nama_barang }} - {{ $item->kategori }} | Stok sekarang: {{ $item->stok }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="alert alert-light border">
            Stok awal tidak diinput manual. Sistem mengambil stok awal dari <strong>stok terakhir barang</strong>.
            <div class="mt-2">Stok awal otomatis: <strong><span id="stok_awal_display">0</span> unit</strong></div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Barang Masuk</label>
                <input type="number" id="barang_masuk" name="barang_masuk" class="form-control hitung-stok" min="0" value="{{ old('barang_masuk', 0) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Barang Keluar / Penjualan</label>
                <input type="number" id="barang_keluar" name="barang_keluar" class="form-control hitung-stok" min="0" value="{{ old('barang_keluar', 0) }}" required>
            </div>
        </div>

        <div class="alert alert-info mt-3">
            Rumus stok akhir: <strong>stok awal otomatis + barang masuk - barang keluar</strong> = <strong><span id="preview_stok_akhir">0</span> unit</strong>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan sebagai Riwayat Baru</button>
            <a href="{{ route('stok.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function stokAwalTerpilih() {
    const select = document.getElementById('id_barang');
    const option = select.options[select.selectedIndex];
    return Number(option?.dataset?.stok || 0);
}

function hitungStokAkhir() {
    const awal = stokAwalTerpilih();
    const masuk = Number(document.getElementById('barang_masuk').value || 0);
    const keluar = Number(document.getElementById('barang_keluar').value || 0);
    document.getElementById('stok_awal_display').innerText = awal;
    document.getElementById('preview_stok_akhir').innerText = Math.max(0, awal + masuk - keluar);
}

document.getElementById('id_barang').addEventListener('change', hitungStokAkhir);
document.querySelectorAll('.hitung-stok').forEach(el => el.addEventListener('input', hitungStokAkhir));
hitungStokAkhir();
</script>
@endpush
