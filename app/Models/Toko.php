<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    protected $table = 'toko';
    protected $primaryKey = 'id_toko';

    protected $fillable = [
        'nama_toko',
        'kode_toko',
        'alamat',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'toko_id', 'id_toko');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'toko_id', 'id_toko');
    }
}
