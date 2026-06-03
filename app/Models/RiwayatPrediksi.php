<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPrediksi extends Model
{
    protected $table = 'riwayat_prediksi';
    protected $primaryKey = 'id_prediksi';

    protected $fillable = [
        'id_barang',
        'id_stok',
        'periode_bulan',
        'penjualan',
        'stok',
        'max_penjualan',
        'max_stok',
        'max_restock',
        'hasil_restock',
        'kategori_restock',
        'derajat_json',
        'rules_json',
        'agregasi_json',
        'tanggal',
    ];

    protected $casts = [
        'derajat_json' => 'array',
        'rules_json' => 'array',
        'agregasi_json' => 'array',
        'tanggal' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function stokPeriode()
    {
        return $this->belongsTo(StokPeriode::class, 'id_stok', 'id_stok');
    }
}
