<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatPrediksi;
use App\Models\StokPeriode;

class DashboardController extends Controller
{
    public function index()
    {
        $periodeIni = now()->format('Y-m');

        $barangQuery = $this->filterBarangByToko(Barang::query());
        $stokQuery = $this->filterStokByToko(StokPeriode::query());
        $riwayatQuery = $this->filterRiwayatByToko(RiwayatPrediksi::query());

        return view('dashboard.index', [
            'totalBarang' => (clone $barangQuery)->count(),
            'totalStok' => (clone $barangQuery)->sum('stok'),
            'totalPrediksi' => (clone $riwayatQuery)->count(),
            'periodeIni' => $periodeIni,
            'totalKeluarBulanIni' => (clone $stokQuery)->where('periode_bulan', $periodeIni)->sum('barang_keluar'),
            'riwayatTerbaru' => (clone $riwayatQuery)->with('barang.toko')->latest('tanggal')->take(5)->get(),
            'barangStokRendah' => (clone $barangQuery)->with('toko')->orderBy('stok')->take(5)->get(),
        ]);
    }
}
