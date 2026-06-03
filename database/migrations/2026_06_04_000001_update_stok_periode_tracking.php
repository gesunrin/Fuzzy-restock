<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stok_periode')) {
            return;
        }

        // Tambah kolom tanggal untuk tracking transaksi/periode.
        // Dibuat nullable dulu supaya aman untuk data lama.
        if (!Schema::hasColumn('stok_periode', 'tanggal')) {
            Schema::table('stok_periode', function (Blueprint $table) {
                $table->date('tanggal')->nullable()->after('periode_bulan');
            });
        }

        // Isi tanggal dari periode_bulan untuk data lama, contoh 2026-06 menjadi 2026-06-01.
        if (Schema::hasColumn('stok_periode', 'periode_bulan')) {
            DB::statement("UPDATE stok_periode SET tanggal = STR_TO_DATE(CONCAT(periode_bulan, '-01'), '%Y-%m-%d') WHERE tanggal IS NULL");
        }

        // WAJIB: buat index baru untuk id_barang lebih dulu.
        // Kalau unique lama langsung dihapus, MySQL error karena index itu masih dipakai foreign key id_barang.
        if (!$this->indexExists('stok_periode', ['id_barang', 'tanggal'])) {
            Schema::table('stok_periode', function (Blueprint $table) {
                $table->index(['id_barang', 'tanggal'], 'stok_periode_id_barang_tanggal_index');
            });
        }

        // Setelah index baru ada, baru hapus unique lama agar input stok bisa jadi history/tracking.
        // Unique lama membuat 1 barang hanya boleh punya 1 data per bulan, padahal revisi butuh tambah baris terus.
        foreach ($this->indexesWithColumns('stok_periode', ['id_barang', 'periode_bulan'], true) as $indexName) {
            DB::statement('ALTER TABLE stok_periode DROP INDEX `' . $indexName . '`');
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('stok_periode')) {
            return;
        }

        foreach ($this->indexesWithColumns('stok_periode', ['id_barang', 'tanggal'], false) as $indexName) {
            DB::statement('ALTER TABLE stok_periode DROP INDEX `' . $indexName . '`');
        }
    }

    private function indexExists(string $table, array $columns): bool
    {
        return count($this->indexesWithColumns($table, $columns, null)) > 0;
    }

    /**
     * Ambil nama index berdasarkan urutan kolom.
     * $unique = true hanya unique, false hanya non-unique, null semua jenis index.
     */
    private function indexesWithColumns(string $table, array $columns, ?bool $unique): array
    {
        $expectedColumns = implode(',', $columns);
        $uniqueSql = '';

        if ($unique === true) {
            $uniqueSql = ' AND MAX(NON_UNIQUE) = 0';
        } elseif ($unique === false) {
            $uniqueSql = ' AND MAX(NON_UNIQUE) = 1';
        }

        $rows = DB::select("\n            SELECT INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS columns_list\n            FROM information_schema.STATISTICS\n            WHERE TABLE_SCHEMA = DATABASE()\n              AND TABLE_NAME = ?\n              AND INDEX_NAME <> 'PRIMARY'\n            GROUP BY INDEX_NAME\n            HAVING columns_list = ? {$uniqueSql}\n        ", [$table, $expectedColumns]);

        return array_map(fn ($row) => $row->INDEX_NAME, $rows);
    }
};
