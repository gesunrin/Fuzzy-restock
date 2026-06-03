# Fix Bulanan dan Rentang Membership 0–40%

Patch ini memperbaiki perhitungan Fuzzy Mamdani agar mengikuti revisi grafik terbaru.

## Perubahan utama

1. Penjualan dihitung berdasarkan `periode_bulan` yang dipilih pada form prediksi, bukan input manual.
2. Penjualan aktual tetap dari total `barang_keluar` pada bulan tersebut.
3. Stok aktual tetap dari `stok_akhir` terbaru pada periode tersebut.
4. Satu input `maksimum` dipakai sebagai batas skala penjualan, stok, dan output restock.
5. Rentang fuzzy terbaru:
   - rendah/sedikit = 0–40% dari maksimum
   - normal/sedang = 20–70% dari maksimum
   - tinggi/banyak = 60–100% dari maksimum
6. Derajat rendah/sedikit dihitung linear dari 0 sampai 40% maksimum.
7. Grafik fungsi keanggotaan, rule aktif, agregasi, centroid, dan hasil restock otomatis ikut berubah karena mengambil nilai dari fungsi membership terbaru.

## Contoh

Jika maksimum = 100:

- penjualan 2 => μ rendah = (40 - 2) / 40 = 0,95
- stok 13 => μ sedikit = (40 - 13) / 40 = 0,675

## Cara pasang

Copy semua folder/file di patch ini ke root project Laravel, lalu pilih replace. Setelah itu jalankan:

```bash
php artisan optimize:clear
php artisan view:clear
```

Buat prediksi baru setelah patch dipasang, karena riwayat lama tetap menyimpan hasil perhitungan lama.
