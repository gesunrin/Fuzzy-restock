<?php

namespace App\Http\Controllers;

use App\Services\FuzzyMamdaniService;
use Illuminate\Http\Request;

class GrafikFuzzyController extends Controller
{
    public function index(Request $request, FuzzyMamdaniService $fuzzy)
    {
        $maksimum = max(1, (int) $request->query('maksimum', 100));

        return view('grafik.index', [
            'maksimum' => $maksimum,
            'penjualanCurve' => $fuzzy->curve($maksimum, ['rendah', 'normal', 'tinggi']),
            'stokCurve' => $fuzzy->curve($maksimum, ['sedikit', 'sedang', 'banyak']),
            'restockCurve' => $fuzzy->curve($maksimum, ['sedikit', 'sedang', 'banyak']),
        ]);
    }
}
