<?php

namespace App\Services;

class FuzzyMamdaniService
{
    public function predict(int|float $penjualan, int|float $stok, int $maxPenjualan = 100, int $maxStok = 100, int $maxRestock = 100): array
    {
        // hitung derajat keanggotaan input
        $muPenjualan = $this->membership($penjualan, $maxPenjualan, ['rendah', 'normal', 'tinggi']);
        $muStok = $this->membership($stok, $maxStok, ['sedikit', 'sedang', 'banyak']);

        // inferensi rules
        $rules = $this->rules();
        $ruleResults = [];

        foreach ($rules as $rule) {
            $alpha = min(
                $muPenjualan[$rule['penjualan']] ?? 0,
                $muStok[$rule['stok']] ?? 0
            );

            
            $ruleResults[] = [
                'kode_rule' => $rule['kode_rule'],
                'kondisi_rule' => $rule['kondisi_rule'],
                'penjualan' => $rule['penjualan'],
                'stok' => $rule['stok'],
                'hasil_restock' => $rule['hasil_restock'],
                'mu_penjualan' => round($muPenjualan[$rule['penjualan']] ?? 0, 4),
                'mu_stok' => round($muStok[$rule['stok']] ?? 0, 4),
                'alpha' => round($alpha, 4),
            ];
        }

        // agregasi 
        $aggregation = $this->aggregation($ruleResults, $maxRestock);
        // deffuzifikasi 
        $hasil = $this->centroid($aggregation);
        $kategori = $this->categoryByMaxMembership($hasil, $maxRestock);

        return [
            'input' => [
                'penjualan' => $penjualan,
                'stok' => $stok,
                'max_penjualan' => $maxPenjualan,
                'max_stok' => $maxStok,
                'max_restock' => $maxRestock,
            ],
            'derajat' => [
                'penjualan' => $muPenjualan,
                'stok' => $muStok,
            ],
            'rules' => $ruleResults,
            'agregasi' => $aggregation,
            'hasil_restock' => round($hasil, 2),
            'kategori_restock' => $kategori,
        ];
    }

    // menghitung derajat keanggotaan input
    public function membership(int|float $x, int|float $max, array $labels): array
    {
        $lowName = $labels[0];
        $midName = $labels[1];
        $highName = $labels[2];

        return [
            $lowName => round($this->leftShoulder($x, 0, 0.40 * $max), 4),
            $midName => round($this->triangle($x, 0.20 * $max, 0.50 * $max, 0.70 * $max), 4),
            $highName => round($this->rightShoulder($x, 0.60 * $max, 1.00 * $max), 4),
        ];
    }

    private function leftShoulder(int|float $x, int|float $a, int|float $b): float
    {
        if ($x <= $a) {
            return 1;
        }

        if ($x >= $b) {
            return 0;
        }

        if ($b == $a) {
            return 0;
        }

        return ($b - $x) / ($b - $a);
    }

    private function triangle(int|float $x, int|float $a, int|float $b, int|float $c): float
    {
        if ($x <= $a || $x >= $c) {
            return 0;
        }

        if ($x == $b) {
            return 1;
        }

        if ($x < $b) {
            return ($x - $a) / ($b - $a);
        }

        return ($c - $x) / ($c - $b);
    }

    private function rightShoulder(int|float $x, int|float $a, int|float $b): float
    {
        if ($x <= $a) {
            return 0;
        }

        if ($x >= $b) {
            return 1;
        }

        if ($b == $a) {
            return 0;
        }

        return ($x - $a) / ($b - $a);
    }

    // inferensi rules
    public function rules(): array
    {
        return [
            ['kode_rule' => 'R1', 'penjualan' => 'tinggi', 'stok' => 'sedikit', 'hasil_restock' => 'banyak', 'kondisi_rule' => 'IF Penjualan Tinggi AND Stok Sedikit THEN Restock Banyak'],
            ['kode_rule' => 'R2', 'penjualan' => 'tinggi', 'stok' => 'sedang', 'hasil_restock' => 'banyak', 'kondisi_rule' => 'IF Penjualan Tinggi AND Stok Sedang THEN Restock Banyak'],
            ['kode_rule' => 'R3', 'penjualan' => 'tinggi', 'stok' => 'banyak', 'hasil_restock' => 'sedang', 'kondisi_rule' => 'IF Penjualan Tinggi AND Stok Banyak THEN Restock Sedang'],
            ['kode_rule' => 'R4', 'penjualan' => 'normal', 'stok' => 'sedikit', 'hasil_restock' => 'banyak', 'kondisi_rule' => 'IF Penjualan Normal AND Stok Sedikit THEN Restock Banyak'],
            ['kode_rule' => 'R5', 'penjualan' => 'normal', 'stok' => 'sedang', 'hasil_restock' => 'sedang', 'kondisi_rule' => 'IF Penjualan Normal AND Stok Sedang THEN Restock Sedang'],
            ['kode_rule' => 'R6', 'penjualan' => 'normal', 'stok' => 'banyak', 'hasil_restock' => 'sedikit', 'kondisi_rule' => 'IF Penjualan Normal AND Stok Banyak THEN Restock Sedikit'],
            ['kode_rule' => 'R7', 'penjualan' => 'rendah', 'stok' => 'sedikit', 'hasil_restock' => 'sedang', 'kondisi_rule' => 'IF Penjualan Rendah AND Stok Sedikit THEN Restock Sedang'],
            ['kode_rule' => 'R8', 'penjualan' => 'rendah', 'stok' => 'sedang', 'hasil_restock' => 'sedikit', 'kondisi_rule' => 'IF Penjualan Rendah AND Stok Sedang THEN Restock Sedikit'],
            ['kode_rule' => 'R9', 'penjualan' => 'rendah', 'stok' => 'banyak', 'hasil_restock' => 'sedikit', 'kondisi_rule' => 'IF Penjualan Rendah AND Stok Banyak THEN Restock Sedikit'],
        ];
    }

    // agregasi hasil inferensi rules 
    private function aggregation(array $ruleResults, int $maxRestock): array
    {
        $data = ['x' => [], 'mu' => []];

        for ($z = 0; $z <= $maxRestock; $z++) {
            $maxMu = 0;

            foreach ($ruleResults as $rule) {
                $alpha = (float) $rule['alpha'];
                if ($alpha <= 0) {
                    continue;
                }

                $muOutput = $this->outputMembership($z, $maxRestock, $rule['hasil_restock']);
                // implikasi dengan min karena and, kemudian agregasi dengan max karena or (memilih yg paling kuat dari derajat keanggotaan terbesar))
                $maxMu = max($maxMu, min($alpha, $muOutput));
            }

            $data['x'][] = $z;
            $data['mu'][] = round($maxMu, 4);
        }

        return $data;
    }

    // menghitung derajat keanggotaan output
    private function outputMembership(int|float $x, int|float $max, string $category): float
    {
        return match ($category) {
            'sedikit' => $this->leftShoulder($x, 0, 0.40 * $max),
            'sedang' => $this->triangle($x, 0.20 * $max, 0.50 * $max, 0.70 * $max),
            'banyak' => $this->rightShoulder($x, 0.60 * $max, 1.00 * $max),
            default => 0,
        };
    }

    // defuzzifikasi dengan metode centroid
    private function centroid(array $aggregation): float
    {
        $numerator = 0;
        $denominator = 0;

        foreach ($aggregation['x'] as $index => $x) {
            $mu = $aggregation['mu'][$index];
            $numerator += $x * $mu;
            $denominator += $mu;
        }

        if ($denominator == 0) {
            return 0;
        }

        return $numerator / $denominator;
    }

    // pelabelan kategori hasil
    private function categoryByMaxMembership(float $value, int $maxRestock): string
    {
        $mu = [
            'sedikit' => $this->outputMembership($value, $maxRestock, 'sedikit'),
            'sedang' => $this->outputMembership($value, $maxRestock, 'sedang'),
            'banyak' => $this->outputMembership($value, $maxRestock, 'banyak'),
        ];

        arsort($mu);
        return ucfirst(array_key_first($mu));
    }

    // membuat grafik kurva keanggotaan output
    public function curve(int $max, array $labels, int $points = 101): array
    {
        $step = max(1, $max / ($points - 1));
        $data = [
            'x' => [],
            $labels[0] => [],
            $labels[1] => [],
            $labels[2] => [],
        ];

        for ($i = 0; $i < $points; $i++) {
            $x = round(min($max, $i * $step), 2);
            $mu = $this->membership($x, $max, $labels);
            $data['x'][] = $x;
            $data[$labels[0]][] = $mu[$labels[0]];
            $data[$labels[1]][] = $mu[$labels[1]];
            $data[$labels[2]][] = $mu[$labels[2]];
        }

        return $data;
    }
}