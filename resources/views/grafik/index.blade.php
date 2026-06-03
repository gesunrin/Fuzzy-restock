@extends('layouts.app')

@section('title', 'Grafik Fuzzy')
@section('page_title', 'Grafik Fungsi Keanggotaan')
@section('page_subtitle', 'Grafik mengikuti pola kecil/rendah 0–40%, sedang/normal 20–70%, besar/tinggi 60–100% dari satu nilai maksimum.')

@section('content')
<div class="content-card mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Maksimum</label>
            <input type="number" name="maksimum" class="form-control" min="1" value="{{ $maksimum }}">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Tampilkan Grafik</button>
        </div>
        <div class="col-md-5">
            <div class="text-muted small">Satu maksimum dipakai untuk penjualan, stok, dan restock. Jika maksimum = 100, semua grafik berskala 0–100.</div>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="content-card">
            <h2 class="card-title-sm">Penjualan (0–{{ $maksimum }})</h2>
            <div style="height: 320px"><canvas id="penjualanChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="content-card">
            <h2 class="card-title-sm">Stok Akhir (0–{{ $maksimum }})</h2>
            <div style="height: 320px"><canvas id="stokChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="content-card">
            <h2 class="card-title-sm">Output Restock (0–{{ $maksimum }})</h2>
            <div style="height: 360px"><canvas id="restockChart"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const penjualanCurve = @json($penjualanCurve);
const stokCurve = @json($stokCurve);
const restockCurve = @json($restockCurve);

drawFuzzyLineChart(
    'penjualanChart',
    'Fungsi Keanggotaan Penjualan',
    penjualanCurve.x,
    datasetsFromCurve(penjualanCurve, ['rendah', 'normal', 'tinggi'])
);

drawFuzzyLineChart(
    'stokChart',
    'Fungsi Keanggotaan Stok',
    stokCurve.x,
    datasetsFromCurve(stokCurve, ['sedikit', 'sedang', 'banyak'])
);

drawFuzzyLineChart(
    'restockChart',
    'Fungsi Keanggotaan Output Restock',
    restockCurve.x,
    datasetsFromCurve(restockCurve, ['sedikit', 'sedang', 'banyak'])
);
</script>
@endpush
