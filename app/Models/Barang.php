<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'toko_id',
        'nama_barang',
        'kategori',
        'stok',
        'harga',
    ];

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'toko_id', 'id_toko');
    }

    public function stokPeriode()
    {
        return $this->hasMany(StokPeriode::class, 'id_barang', 'id_barang');
    }

    public function riwayatPrediksi()
    {
        return $this->hasMany(RiwayatPrediksi::class, 'id_barang', 'id_barang');
    }
}
