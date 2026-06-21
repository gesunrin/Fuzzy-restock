<?php

use App\Http\Controllers\AturanFuzzyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GrafikFuzzyController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\RiwayatPrediksiController;
use App\Http\Controllers\StokPeriodeController;
use App\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/prediksi', [PrediksiController::class, 'create'])->name('prediksi.create');
    Route::post('/prediksi', [PrediksiController::class, 'store'])->name('prediksi.store');
    Route::get('/prediksi/hasil/{riwayat}', [PrediksiController::class, 'hasil'])->name('prediksi.hasil');
    Route::get('/api/stok-periode', [PrediksiController::class, 'getStokPeriode'])->name('api.stok-periode');

    Route::resource('/barang', BarangController::class)->except(['show']);
    Route::resource('/stok', StokPeriodeController::class)->except(['show']);

    Route::get('/riwayat', [RiwayatPrediksiController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{riwayat}', [RiwayatPrediksiController::class, 'show'])->name('riwayat.show');
    Route::delete('/riwayat/{riwayat}', [RiwayatPrediksiController::class, 'destroy'])->name('riwayat.destroy');

    Route::get('/aturan', [AturanFuzzyController::class, 'index'])->name('aturan.index');
    Route::get('/grafik-fuzzy', [GrafikFuzzyController::class, 'index'])->name('grafik.index');
    Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
});
