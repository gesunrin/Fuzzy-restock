<?php

namespace Database\Seeders;

use App\Models\AturanFuzzy;
use Illuminate\Database\Seeder;

class AturanFuzzySeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            ['R1', 'tinggi', 'sedikit', 'banyak', 'IF Penjualan Tinggi AND Stok Sedikit THEN Restock Banyak', 'Restock Banyak'],
            ['R2', 'tinggi', 'sedang', 'banyak', 'IF Penjualan Tinggi AND Stok Sedang THEN Restock Banyak', 'Restock Banyak'],
            ['R3', 'tinggi', 'banyak', 'sedang', 'IF Penjualan Tinggi AND Stok Banyak THEN Restock Sedang', 'Restock Sedang'],
            ['R4', 'normal', 'sedikit', 'banyak', 'IF Penjualan Normal AND Stok Sedikit THEN Restock Banyak', 'Restock Banyak'],
            ['R5', 'normal', 'sedang', 'sedang', 'IF Penjualan Normal AND Stok Sedang THEN Restock Sedang', 'Restock Sedang'],
            ['R6', 'normal', 'banyak', 'sedikit', 'IF Penjualan Normal AND Stok Banyak THEN Restock Sedikit', 'Restock Sedikit'],
            ['R7', 'rendah', 'sedikit', 'sedang', 'IF Penjualan Rendah AND Stok Sedikit THEN Restock Sedang', 'Restock Sedang'],
            ['R8', 'rendah', 'sedang', 'sedikit', 'IF Penjualan Rendah AND Stok Sedang THEN Restock Sedikit', 'Restock Sedikit'],
            ['R9', 'rendah', 'banyak', 'sedikit', 'IF Penjualan Rendah AND Stok Banyak THEN Restock Sedikit', 'Restock Sedikit'],
        ];

        foreach ($rules as $rule) {
            AturanFuzzy::updateOrCreate(
                ['kode_rule' => $rule[0]],
                [
                    'penjualan' => $rule[1],
                    'stok' => $rule[2],
                    'hasil_restock' => $rule[3],
                    'kondisi_rule' => $rule[4],
                    'hasil_rule' => $rule[5],
                ]
            );
        }
    }
}
