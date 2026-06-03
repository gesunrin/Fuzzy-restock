<?php

namespace App\Http\Controllers;

use App\Models\AturanFuzzy;
use Illuminate\Http\Request;

class AturanFuzzyController extends Controller
{
    public function index()
    {
        $aturan = AturanFuzzy::orderBy('id_rule')->get();
        return view('aturan.index', compact('aturan'));
    }
}
