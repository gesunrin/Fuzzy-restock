<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\StokPeriode;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AturanFuzzySeeder::class);

        $barang = Barang::firstOrCreate(
            ['nama_barang' => 'Contoh Barang A'],
            ['kategori' => 'Makanan', 'stok' => 20, 'harga' => 15000]
        );

        StokPeriode::updateOrCreate(
            ['id_barang' => $barang->id_barang, 'periode_bulan' => now()->format('Y-m')],
            [
                'stok_awal' => 50,
                'barang_masuk' => 55,
                'barang_keluar' => 85,
                'stok_akhir' => 20,
            ]
        );
    }
}
