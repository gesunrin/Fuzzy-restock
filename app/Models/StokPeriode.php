<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokPeriode extends Model
{
    protected $table = 'stok_periode';
    protected $primaryKey = 'id_stok';

    protected $fillable = [
        'id_barang',
        'tanggal',
        'periode_bulan',
        'stok_awal',
        'barang_masuk',
        'barang_keluar',
        'stok_akhir',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function riwayatPrediksi()
    {
        return $this->hasMany(RiwayatPrediksi::class, 'id_stok', 'id_stok');
    }
}
