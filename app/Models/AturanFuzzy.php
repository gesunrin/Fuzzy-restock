<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AturanFuzzy extends Model
{
    protected $table = 'aturan_fuzzy';
    protected $primaryKey = 'id_rule';

    protected $fillable = [
        'kode_rule',
        'penjualan',
        'stok',
        'hasil_restock',
        'kondisi_rule',
        'hasil_rule',
    ];
}
