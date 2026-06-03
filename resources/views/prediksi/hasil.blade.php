@extends('layouts.app')

@section('title', 'Hasil Prediksi')
@section('page_title', 'Hasil Prediksi Restock')
@section('page_subtitle', 'Menampilkan fuzzifikasi, evaluasi rule, agregasi, defuzzifikasi, dan rekomendasi restock.')

@section('content')
@php
    $derajat = $riwayat->derajat_json ?? [];
    $rules = $riwayat->rules_json ?? [];
    $agregasi = $riwayat->agregasi_json ?? ['x' => [], 'mu' => []];
    $maksimum = $riwayat->max_penjualan;
@endphp

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="result-panel h-100">
            <div class="mb-2">Rekomendasi Restock</div>
            <div class="result-number">{{ number_format($riwayat->hasil_restock, 0) }}</div>
            <div class="fs-5 fw-bold mt-2">unit barang</div>
            <hr class="border-light opacity-50">
            <div class="d-flex justify-content-between"><span>Kategori</span><strong>{{ $riwayat->kategori_restock }}</strong></div>
            <div class="d-flex justify-content-between"><span>Barang</span><strong>{{ $riwayat->barang->nama_barang ?? '-' }}</strong></div>
            <div class="d-flex justify-content-between"><span>Tanggal Hitung</span><strong>{{ $riwayat->tanggal->format('d/m/Y') }}</strong></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Input yang Dipakai Sistem</h2>
            <div class="row g-3">
                <div class="col-md-4"><div class="p-3 bg-light rounded-4"><div class="text-muted small">Penjualan Periode</div><strong>{{ $riwayat->penjualan }}</strong></div></div>
                <div class="col-md-4"><div class="p-3 bg-light rounded-4"><div class="text-muted small">Stok Akhir</div><strong>{{ $riwayat->stok }}</strong></div></div>
                <div class="col-md-4"><div class="p-3 bg-light rounded-4"><div class="text-muted small">Maksimum</div><strong>{{ $maksimum }}</strong></div></div>
            </div>
            <p class="text-muted mt-3 mb-1"><strong>Periode:</strong> {{ $riwayat->periode_bulan }}</p>
            <p class="text-muted mb-0">Nilai maksimum dipakai sebagai skala penjualan, stok, dan output restock. Defuzzifikasi memakai metode centroid: z* = Σ(z × μ(z)) / Σμ(z).</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Nilai Keanggotaan Penjualan</h2>
            <table class="table">
                <thead><tr><th>Himpunan</th><th>Nilai μ</th></tr></thead>
                <tbody>
                @foreach(($derajat['penjualan'] ?? []) as $nama => $nilai)
                    <tr><td>{{ ucfirst($nama) }}</td><td><strong>{{ number_format((float) $nilai, 4) }}</strong></td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Nilai Keanggotaan Stok</h2>
            <table class="table">
                <thead><tr><th>Himpunan</th><th>Nilai μ</th></tr></thead>
                <tbody>
                @foreach(($derajat['stok'] ?? []) as $nama => $nilai)
                    <tr><td>{{ ucfirst($nama) }}</td><td><strong>{{ number_format((float) $nilai, 4) }}</strong></td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="content-card mb-4">
    <h2 class="card-title-sm">Perhitungan Setiap Rule</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
            <tr>
                <th>Rule</th>
                <th>Kondisi</th>
                <th>μ Penjualan</th>
                <th>μ Stok</th>
                <th>α = MIN</th>
                <th>Output</th>
            </tr>
            </thead>
            <tbody>
            @foreach($rules as $rule)
                <tr class="{{ ($rule['alpha'] ?? 0) > 0 ? 'table-success' : '' }}">
                    <td><strong>{{ $rule['kode_rule'] }}</strong></td>
                    <td>{{ $rule['kondisi_rule'] }}</td>
                    <td>{{ number_format((float) $rule['mu_penjualan'], 4) }}</td>
                    <td>{{ number_format((float) $rule['mu_stok'], 4) }}</td>
                    <td><strong>{{ number_format((float) $rule['alpha'], 4) }}</strong></td>
                    <td>{{ ucfirst($rule['hasil_restock']) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="content-card mb-4">
    <h2 class="card-title-sm">Grafik Hasil Agregasi Fuzzy</h2>
    <div style="height: 360px"><canvas id="aggregationChart"></canvas></div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('prediksi.create') }}" class="btn btn-primary">Prediksi Lagi</a>
    <a href="{{ route('riwayat.index') }}" class="btn btn-light">Lihat Riwayat</a>
</div>
@endsection

@push('scripts')
<script>
const agregasi = @json($agregasi);
drawFuzzyLineChart('aggregationChart', 'Agregasi Output Restock', agregasi.x, [
    { label: 'μ Agregasi', data: agregasi.mu, borderWidth: 3, fill: true }
]);
</script>
@endpush
