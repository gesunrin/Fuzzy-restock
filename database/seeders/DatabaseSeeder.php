<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\StokPeriode;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AturanFuzzySeeder::class);

        $tokos = [
            'PUSAT' => Toko::updateOrCreate(
                ['kode_toko' => 'PUSAT'],
                ['nama_toko' => 'Toko Pusat', 'alamat' => 'Akun admin semua toko']
            ),
            'BERKAH' => Toko::updateOrCreate(
                ['kode_toko' => 'BERKAH'],
                ['nama_toko' => 'Berkah MartToko', 'alamat' => 'Cabang Berkah MartToko']
            ),
            'AMANAH' => Toko::updateOrCreate(
                ['kode_toko' => 'AMANAH'],
                ['nama_toko' => 'AmanahRezeki', 'alamat' => 'Cabang AmanahRezeki']
            ),
            'BAROKAH' => Toko::updateOrCreate(
                ['kode_toko' => 'BAROKAH'],
                ['nama_toko' => 'Barokah Abadi', 'alamat' => 'Cabang Barokah Abadi']
            ),
        ];

        $password = Hash::make('password123');

        User::updateOrCreate(
            ['email' => 'admin@fuzzyrestock.test'],
            [
                'name' => 'Admin Fuzzy Restock',
                'password' => $password,
                'role' => 'admin',
                'toko_id' => $tokos['PUSAT']->id_toko,
            ]
        );

        foreach ([
            ['email' => 'berkahmarttoko@fuzzyrestock.test', 'name' => 'Pemilik Berkah MartToko', 'toko' => 'BERKAH'],
            ['email' => 'amanahrezeki@fuzzyrestock.test', 'name' => 'Pemilik AmanahRezeki', 'toko' => 'AMANAH'],
            ['email' => 'barokahabadi@fuzzyrestock.test', 'name' => 'Pemilik Barokah Abadi', 'toko' => 'BAROKAH'],
        ] as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $password,
                    'role' => 'pemilik_toko',
                    'toko_id' => $tokos[$user['toko']]->id_toko,
                ]
            );
        }

        foreach ([
            ['toko' => 'BERKAH', 'nama' => 'Contoh Barang Berkah MartToko', 'kategori' => 'Makanan', 'stok' => 20, 'harga' => 15000],
            ['toko' => 'AMANAH', 'nama' => 'Contoh Barang AmanahRezeki', 'kategori' => 'Minuman', 'stok' => 35, 'harga' => 12000],
            ['toko' => 'BAROKAH', 'nama' => 'Contoh Barang Barokah Abadi', 'kategori' => 'Kebutuhan Harian', 'stok' => 12, 'harga' => 18000],
        ] as $item) {
            $barang = Barang::updateOrCreate(
                ['toko_id' => $tokos[$item['toko']]->id_toko, 'nama_barang' => $item['nama']],
                ['kategori' => $item['kategori'], 'stok' => $item['stok'], 'harga' => $item['harga']]
            );

            StokPeriode::updateOrCreate(
                [
                    'id_barang' => $barang->id_barang,
                    'tanggal' => now()->startOfMonth()->toDateString(),
                ],
                [
                    'periode_bulan' => now()->format('Y-m'),
                    'stok_awal' => 50,
                    'barang_masuk' => 55,
                    'barang_keluar' => max(1, 50 + 55 - $item['stok']),
                    'stok_akhir' => $item['stok'],
                ]
            );
        }
    }
}
