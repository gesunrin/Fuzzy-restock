@extends('layouts.app')

@section('title', 'Tentang Sistem')
@section('page_title', 'Tentang Sistem')
@section('page_subtitle', 'Penjelasan konsep sistem prediksi restock barang menggunakan metode Fuzzy Mamdani.')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Deskripsi Sistem</h2>
            <p>Sistem ini digunakan untuk membantu menentukan rekomendasi jumlah restock barang. Data utama yang digunakan adalah penjualan bulanan dan stok akhir barang.</p>
            <p>Nilai penjualan diambil dari barang keluar, sedangkan stok diambil dari stok akhir. Sistem kemudian menghitung nilai fuzzy berdasarkan himpunan rendah/sedang/tinggi atau sedikit/sedang/banyak.</p>
            <p class="mb-0">Hasil akhir berupa angka restock diperoleh menggunakan metode defuzzifikasi centroid.</p>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Rumus Utama</h2>
            <div class="mb-3">
                <strong>Stok Akhir</strong>
                <div class="text-muted">stok awal + barang masuk - barang keluar</div>
            </div>
            <div class="mb-3">
                <strong>Evaluasi Rule</strong>
                <div class="text-muted">α = MIN(μ penjualan, μ stok)</div>
            </div>
            <div class="mb-3">
                <strong>Agregasi</strong>
                <div class="text-muted">μ agregasi = MAX dari semua output rule</div>
            </div>
            <div>
                <strong>Centroid</strong>
                <div class="text-muted">z* = Σ(z × μ(z)) / Σμ(z)</div>
            </div>
        </div>
    </div>
</div>
@endsection
