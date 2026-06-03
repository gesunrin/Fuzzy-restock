# Sistem Prediksi Restock Barang - Fuzzy Mamdani

Patch ini memakai revisi rentang fuzzy terbaru. Sistem mengambil penjualan dan stok dari tracking keluar-masuk barang, lalu menghitung rekomendasi restock dengan metode Fuzzy Mamdani.

## Variabel yang digunakan

- Penjualan = total barang keluar pada periode bulan yang dipilih.
- Stok = stok akhir terbaru pada periode bulan tersebut.
- Maksimum = satu batas skala yang diinput pada form prediksi dan dipakai untuk penjualan, stok, serta output restock.

## Rentang fungsi keanggotaan

Semua rentang dihitung berdasarkan nilai maksimum.

- Kecil/Rendah/Sedikit: 0%–40% dari maksimum.
- Sedang/Normal: 20%–70% dari maksimum, puncak di 50%.
- Besar/Tinggi/Banyak: 60%–100% dari maksimum.

## Rumus membership

### Rendah/Sedikit

Jika batas maksimum adalah M, maka batas rendah/sedikit adalah 40% × M.

- μ(x) = 1, jika x = 0.
- μ(x) = (0,40M - x) / 0,40M, jika 0 < x < 0,40M.
- μ(x) = 0, jika x >= 0,40M.

### Normal/Sedang

- μ(x) = 0, jika x <= 0,20M atau x >= 0,70M.
- μ(x) = (x - 0,20M) / (0,50M - 0,20M), jika 0,20M < x < 0,50M.
- μ(x) = (0,70M - x) / (0,70M - 0,50M), jika 0,50M < x < 0,70M.
- μ(x) = 1, jika x = 0,50M.

### Tinggi/Banyak

- μ(x) = 0, jika x <= 0,60M.
- μ(x) = (x - 0,60M) / (1,00M - 0,60M), jika 0,60M < x < 1,00M.
- μ(x) = 1, jika x >= 1,00M.

## Proses Mamdani

1. Fuzzifikasi: menghitung derajat keanggotaan penjualan dan stok.
2. Evaluasi rule: kombinasi AND dalam satu rule dihitung dengan MIN.
3. Agregasi: hasil semua rule digabung dengan MAX.
4. Defuzzifikasi: hasil agregasi dihitung dengan metode centroid untuk mendapatkan angka restock akhir.

## Contoh

Jika maksimum = 100:

- Penjualan = 2, maka μ rendah = (40 - 2) / 40 = 0,95.
- Stok = 13, maka μ sedikit = (40 - 13) / 40 = 0,675.

Nilai ini kemudian masuk ke rule Mamdani. Rule yang memakai AND dihitung dengan MIN, lalu semua output rule digabung dengan MAX sebelum dihitung centroid.
