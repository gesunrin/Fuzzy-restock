@extends('layouts.app')

@section('title', 'Prediksi Restock')
@section('page_title', 'Prediksi Restock')
@section('page_subtitle', 'Prediksi jumlah restock berdasarkan penjualan per bulan dan stok akhir terbaru menggunakan Fuzzy Mamdani.')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="content-card">
            <h2 class="card-title-sm">Form Prediksi</h2>
            <form method="POST" action="{{ route('prediksi.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <select name="id_barang" id="id_barang" class="form-select" required>
                        <option value="">Pilih barang</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id_barang }}" @selected(old('id_barang') == $item->id_barang)>
                                {{ $item->nama_barang }} - {{ $item->kategori }} | Stok sekarang: {{ $item->stok }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Penjualan dan stok tidak diinput manual. Sistem mengambil dari tabel keluar-masuk.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Periode Bulan</label>
                    <input type="month" name="periode_bulan" id="periode_bulan" class="form-control" value="{{ old('periode_bulan', $periodeDefault ?? now()->format('Y-m')) }}" required>
                    <div class="form-text">Penjualan diambil dari total barang keluar pada bulan yang dipilih.</div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label">Penjualan Periode Ini</label>
                        <input type="number" id="display_penjualan" class="form-control" value="0" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok Akhir / Stok Saat Ini</label>
                        <input type="number" id="display_stok" class="form-control" value="0" readonly>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-12">
                        <label class="form-label">Batas Maksimum Penjualan dan Stok</label>
                        <input type="number" name="maksimum" class="form-control" min="1" value="{{ old('maksimum', 100) }}" required>
                        <div class="form-text">Cukup satu batas maksimum. Nilai ini dipakai sebagai skala grafik penjualan, stok, dan output restock. Contoh: jika maksimum = 100, maka range fuzzy memakai 0–100.</div>
                    </div>
                </div>

                <div class="alert alert-light border mt-3 mb-0" id="info_data">
                    Pilih barang dan periode bulan untuk mengambil data otomatis dari tracking keluar-masuk stok.
                </div>

                <button class="btn btn-primary mt-4"><i class="bi bi-cpu"></i> Hitung Prediksi</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="content-card h-100">
            <h2 class="card-title-sm">Ketentuan Variabel</h2>
            <div class="mb-3"><span class="badge-soft">Penjualan</span> otomatis dari total barang keluar pada periode bulan yang dipilih.</div>
            <div class="mb-3"><span class="badge-soft">Stok</span> otomatis dari stok akhir terbaru pada periode tersebut. Jika belum ada transaksi, sistem memakai stok saat ini.</div>
            <div class="mb-3"><span class="badge-soft">Maksimum</span> satu nilai batas untuk penjualan, stok, dan grafik output restock.</div>
            <div class="mb-3"><span class="badge-soft">Restock</span> hasil rekomendasi jumlah barang yang perlu ditambahkan.</div>
            <hr>
            <p class="small text-muted mb-0">Fungsi fuzzy mengikuti grafik: kecil/rendah 0–40%, sedang/normal 20–70%, besar/tinggi 60–100% dari nilai maksimum. Contoh maksimum 100 dan penjualan 2: μ rendah = (40 - 2) / 40 = 0,95.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function ambilDataPrediksi() {
    const barang = document.getElementById('id_barang').value;
    const periode = document.getElementById('periode_bulan').value;
    const info = document.getElementById('info_data');

    if (!barang || !periode) {
        document.getElementById('display_penjualan').value = 0;
        document.getElementById('display_stok').value = 0;
        info.innerHTML = 'Pilih barang dan periode bulan untuk mengambil data otomatis dari tracking keluar-masuk stok.';
        return;
    }

    const url = `{{ route('api.stok-periode') }}?id_barang=${barang}&periode_bulan=${periode}`;
    const response = await fetch(url);
    const data = await response.json();

    document.getElementById('display_penjualan').value = data.penjualan ?? 0;
    document.getElementById('display_stok').value = data.stok ?? 0;

    if (data.punya_transaksi) {
        info.innerHTML = `Data otomatis diambil dari <strong>${data.jumlah_transaksi}</strong> transaksi pada periode <strong>${data.periode_bulan}</strong>. Barang masuk periode ini: <strong>${data.barang_masuk_periode}</strong>. Tanggal stok terbaru: <strong>${data.tanggal_stok_terbaru ?? '-'}</strong>.`;
    } else {
        info.innerHTML = `Barang ini belum punya transaksi keluar-masuk pada periode <strong>${data.periode_bulan}</strong>. Penjualan dianggap 0, sedangkan stok memakai stok saat ini dari data barang.`;
    }
}

document.getElementById('id_barang').addEventListener('change', ambilDataPrediksi);
document.getElementById('periode_bulan').addEventListener('change', ambilDataPrediksi);
ambilDataPrediksi();
</script>
@endpush
