<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_periode', function (Blueprint $table) {
            $table->id('id_stok');
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->cascadeOnDelete();
            $table->date('tanggal');
            $table->char('periode_bulan', 7);
            $table->integer('stok_awal')->default(0);
            $table->integer('barang_masuk')->default(0);
            $table->integer('barang_keluar')->default(0);
            $table->integer('stok_akhir')->default(0);
            $table->timestamps();
            $table->index(['id_barang', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_periode');
    }
};
