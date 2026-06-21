<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');

        $barang = $this->filterBarangByToko(Barang::query())
            ->with('toko')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($inner) use ($keyword) {
                    $inner->where('nama_barang', 'like', "%{$keyword}%")
                        ->orWhere('kategori', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('barang.index', compact('barang', 'keyword'));
    }

    public function create()
    {
        return view('barang.form', ['barang' => new Barang(), 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $data['toko_id'] = $this->currentTokoId();
        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $this->ensureBarangAllowed($barang);
        return view('barang.form', ['barang' => $barang, 'mode' => 'edit']);
    }

    public function update(Request $request, Barang $barang)
    {
        $this->ensureBarangAllowed($barang);

        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $this->ensureBarangAllowed($barang);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}
