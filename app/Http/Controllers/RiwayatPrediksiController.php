<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPrediksi;
use Illuminate\Http\Request;

class RiwayatPrediksiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');
        $periode = $request->query('periode');

        $riwayat = $this->filterRiwayatByToko(RiwayatPrediksi::query())
            ->with('barang.toko')
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('barang', function ($barang) use ($keyword) {
                    $barang->where('nama_barang', 'like', "%{$keyword}%");
                });
            })
            ->when($periode, fn ($query) => $query->where('periode_bulan', $periode))
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat.index', compact('riwayat', 'keyword', 'periode'));
    }

    public function show(RiwayatPrediksi $riwayat)
    {
        $this->ensureRiwayatAllowed($riwayat);
        $riwayat->load('barang.toko', 'stokPeriode');
        return view('prediksi.hasil', compact('riwayat'));
    }

    public function destroy(RiwayatPrediksi $riwayat)
    {
        $this->ensureRiwayatAllowed($riwayat);
        $riwayat->delete();
        return redirect()->route('riwayat.index')->with('success', 'Riwayat prediksi berhasil dihapus.');
    }
}
