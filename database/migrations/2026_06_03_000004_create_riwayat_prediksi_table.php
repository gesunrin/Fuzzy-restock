<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_prediksi', function (Blueprint $table) {
            $table->id('id_prediksi');
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->cascadeOnDelete();
            $table->foreignId('id_stok')->nullable()->constrained('stok_periode', 'id_stok')->nullOnDelete();
            $table->char('periode_bulan', 7);
            $table->integer('penjualan');
            $table->integer('stok');
            $table->integer('max_penjualan')->default(100);
            $table->integer('max_stok')->default(100);
            $table->integer('max_restock')->default(100);
            $table->decimal('hasil_restock', 10, 2);
            $table->string('kategori_restock', 20);
            $table->json('derajat_json')->nullable();
            $table->json('rules_json')->nullable();
            $table->json('agregasi_json')->nullable();
            $table->dateTime('tanggal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_prediksi');
    }
};
