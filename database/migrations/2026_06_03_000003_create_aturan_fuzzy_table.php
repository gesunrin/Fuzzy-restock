<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_fuzzy', function (Blueprint $table) {
            $table->id('id_rule');
            $table->string('kode_rule', 10);
            $table->string('penjualan', 20);
            $table->string('stok', 20);
            $table->string('hasil_restock', 20);
            $table->text('kondisi_rule');
            $table->string('hasil_rule', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_fuzzy');
    }
};
