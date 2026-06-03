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

        return view('dashboard.index', [
            'totalBarang' => Barang::count(),
            'totalStok' => Barang::sum('stok'),
            'totalPrediksi' => RiwayatPrediksi::count(),
            'periodeIni' => $periodeIni,
            'totalKeluarBulanIni' => StokPeriode::where('periode_bulan', $periodeIni)->sum('barang_keluar'),
            'riwayatTerbaru' => RiwayatPrediksi::with('barang')->latest('tanggal')->take(5)->get(),
            'barangStokRendah' => Barang::orderBy('stok')->take(5)->get(),
        ]);
    }
}
