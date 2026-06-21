<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatPrediksi;
use App\Models\StokPeriode;
use App\Services\FuzzyMamdaniService;
use Illuminate\Http\Request;

class PrediksiController extends Controller
{
    public function create()
    {
        $barang = $this->filterBarangByToko(Barang::query())->orderBy('nama_barang')->get();
        $periodeDefault = now()->format('Y-m');

        return view('prediksi.input', compact('barang', 'periodeDefault'));
    }

    public function store(Request $request, FuzzyMamdaniService $fuzzy)
    {
        $data = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'periode_bulan' => ['required', 'regex:/^\\d{4}-\\d{2}$/'],
            'maksimum' => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($data['id_barang']);
        $this->ensureBarangAllowed($barang);
        $periode = $data['periode_bulan'];

        // Penjualan diambil dari total barang keluar pada periode bulan yang dipilih.
        $records = StokPeriode::where('id_barang', $barang->id_barang)
            ->where('periode_bulan', $periode);

        $penjualan = (int) (clone $records)->sum('barang_keluar');

        // Stok yang dipakai fuzzy adalah stok akhir terbaru pada periode tersebut.
        // Jika belum ada transaksi pada periode itu, sistem memakai stok saat ini dari tabel barang.
        $stokTerbaru = StokPeriode::where('id_barang', $barang->id_barang)
            ->where('periode_bulan', $periode)
            ->latest('tanggal')
            ->latest('id_stok')
            ->first();

        $stok = (int) ($stokTerbaru?->stok_akhir ?? $barang->stok);
        $maksimum = (int) $data['maksimum'];

        $hasil = $fuzzy->predict(
            $penjualan,
            $stok,
            $maksimum,
            $maksimum,
            $maksimum
        );

        $riwayat = RiwayatPrediksi::create([
            'id_barang' => $barang->id_barang,
            'id_stok' => $stokTerbaru?->id_stok,
            'periode_bulan' => $periode,
            'penjualan' => $penjualan,
            'stok' => $stok,
            'max_penjualan' => $maksimum,
            'max_stok' => $maksimum,
            'max_restock' => $maksimum,
            'hasil_restock' => $hasil['hasil_restock'],
            'kategori_restock' => $hasil['kategori_restock'],
            'derajat_json' => $hasil['derajat'],
            'rules_json' => $hasil['rules'],
            'agregasi_json' => $hasil['agregasi'],
            'tanggal' => now(),
        ]);

        return redirect()->route('prediksi.hasil', $riwayat->id_prediksi);
    }

    public function hasil(RiwayatPrediksi $riwayat)
    {
        $this->ensureRiwayatAllowed($riwayat);
        $riwayat->load('barang.toko', 'stokPeriode');
        return view('prediksi.hasil', compact('riwayat'));
    }

    public function getStokPeriode(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'periode_bulan' => ['nullable', 'regex:/^\\d{4}-\\d{2}$/'],
        ]);

        $barang = Barang::findOrFail($request->id_barang);
        $this->ensureBarangAllowed($barang);
        $periode = $request->query('periode_bulan', now()->format('Y-m'));

        $records = StokPeriode::where('id_barang', $barang->id_barang)
            ->where('periode_bulan', $periode);

        $penjualan = (int) (clone $records)->sum('barang_keluar');
        $barangMasuk = (int) (clone $records)->sum('barang_masuk');
        $jumlahTransaksi = (int) (clone $records)->count();

        $stokTerbaru = StokPeriode::where('id_barang', $barang->id_barang)
            ->where('periode_bulan', $periode)
            ->latest('tanggal')
            ->latest('id_stok')
            ->first();

        return response()->json([
            'found' => true,
            'punya_transaksi' => $jumlahTransaksi > 0,
            'periode_bulan' => $periode,
            'id_stok' => $stokTerbaru?->id_stok,
            'penjualan' => $penjualan,
            'stok' => (int) ($stokTerbaru?->stok_akhir ?? $barang->stok),
            'barang_masuk_periode' => $barangMasuk,
            'jumlah_transaksi' => $jumlahTransaksi,
            'stok_awal_terbaru' => $stokTerbaru?->stok_awal,
            'stok_akhir_terbaru' => $stokTerbaru?->stok_akhir ?? (int) $barang->stok,
            'tanggal_stok_terbaru' => $stokTerbaru?->tanggal?->format('d/m/Y'),
        ]);
    }
}
