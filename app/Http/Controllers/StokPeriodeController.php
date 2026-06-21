<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokPeriode;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StokPeriodeController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->query('periode', now()->format('Y-m'));

        $stokPeriode = $this->filterStokByToko(StokPeriode::query())
            ->with('barang.toko')
            ->when($periode, fn ($query) => $query->where('periode_bulan', $periode))
            ->latest('tanggal')
            ->latest('id_stok')
            ->paginate(10)
            ->withQueryString();

        return view('stok.index', compact('stokPeriode', 'periode'));
    }

    public function create()
    {
        return view('stok.form', [
            'stok' => new StokPeriode(['tanggal' => now()->toDateString(), 'periode_bulan' => now()->format('Y-m')]),
            'barang' => $this->filterBarangByToko(Barang::query())->orderBy('nama_barang')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'tanggal' => 'required|date',
            'barang_masuk' => 'required|integer|min:0',
            'barang_keluar' => 'required|integer|min:0',
        ]);

        $barangCheck = Barang::findOrFail($data['id_barang']);
        $this->ensureBarangAllowed($barangCheck);

        DB::transaction(function () use ($data) {
            $barang = Barang::where('id_barang', $data['id_barang'])->lockForUpdate()->firstOrFail();
            $this->ensureBarangAllowed($barang);

            $stokAwal = (int) $barang->stok;
            $stokAkhir = max(0, $stokAwal + (int) $data['barang_masuk'] - (int) $data['barang_keluar']);

            StokPeriode::create([
                'id_barang' => $barang->id_barang,
                'tanggal' => Carbon::parse($data['tanggal'])->toDateString(),
                'periode_bulan' => Carbon::parse($data['tanggal'])->format('Y-m'),
                'stok_awal' => $stokAwal,
                'barang_masuk' => $data['barang_masuk'],
                'barang_keluar' => $data['barang_keluar'],
                'stok_akhir' => $stokAkhir,
            ]);

            $barang->update(['stok' => $stokAkhir]);
        });

        return redirect()->route('stok.index', ['periode' => Carbon::parse($data['tanggal'])->format('Y-m')])
            ->with('success', 'Data keluar-masuk berhasil ditambahkan sebagai riwayat baru. Stok awal diambil otomatis dari stok terakhir.');
    }

    public function edit(StokPeriode $stok)
    {
        $this->ensureStokAllowed($stok);
        return redirect()->route('stok.index', ['periode' => $stok->periode_bulan])
            ->with('success', 'Data keluar-masuk dibuat sebagai riwayat/tracking, jadi tidak diedit langsung. Tambahkan transaksi baru jika ada perubahan stok.');
    }

    public function update(Request $request, StokPeriode $stok)
    {
        $this->ensureStokAllowed($stok);
        return redirect()->route('stok.index', ['periode' => $stok->periode_bulan])
            ->with('success', 'Data keluar-masuk dibuat sebagai riwayat/tracking, jadi tidak diedit langsung. Tambahkan transaksi baru jika ada perubahan stok.');
    }

    public function destroy(StokPeriode $stok)
    {
        $this->ensureStokAllowed($stok);

        $periode = $stok->periode_bulan;
        $idBarang = $stok->id_barang;
        $stok->delete();

        $latest = StokPeriode::where('id_barang', $idBarang)
            ->latest('tanggal')
            ->latest('id_stok')
            ->first();

        $barang = Barang::find($idBarang);
        if ($barang) {
            $barang->update(['stok' => $latest?->stok_akhir ?? 0]);
        }

        return redirect()->route('stok.index', ['periode' => $periode])
            ->with('success', 'Data stok berhasil dihapus. Stok barang dikembalikan ke stok akhir terbaru yang tersisa.');
    }
}
