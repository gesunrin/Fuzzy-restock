# Revisi Fuzzy Restock

Isi ZIP ini hanya file yang perlu di-replace ke project Laravel `fuzzy-restock`.

## Yang direvisi

1. **Maksimum dibuat satu saja**
   - Form prediksi sekarang hanya punya input `Maksimum`.
   - Nilai maksimum yang sama dipakai untuk:
     - maksimal penjualan,
     - maksimal stok,
     - maksimal restock.
   - Contoh: jika maksimum = 100, maka semua grafik memakai skala 0–100.

2. **Data prediksi tidak diketik manual**
   - Penjualan otomatis dari total `barang_keluar` dalam 30 hari terakhir.
   - Stok otomatis dari stok akhir terbaru / stok saat ini pada tabel `barang`.

3. **Keluar-masuk stok menjadi tracking/history**
   - Form input stok tidak lagi mengisi stok awal.
   - Stok awal otomatis dari stok terakhir barang.
   - Form hanya input tanggal, barang masuk, dan barang keluar.
   - Setiap simpan akan membuat baris riwayat baru, bukan mengganti data lama.

4. **Transisi grafik fuzzy disesuaikan dengan catatan gambar**
   - Kecil/Rendah/Sedikit = 0–30%.
   - Sedang/Normal = 20–70%, puncak 50%.
   - Besar/Tinggi/Banyak = 60–100%.

## Cara pasang

1. Extract ZIP ini.
2. Copy semua folder/file di dalam ZIP ke:

```text
C:\laragon\www\fuzzy-restock
```

3. Pilih **Replace the files in the destination**.
4. Buka terminal Laragon:

```bash
cd C:\laragon\www\fuzzy-restock
php artisan migrate
php artisan view:clear
php artisan serve
```

5. Buka browser:

```text
http://127.0.0.1:8000
```

## Catatan database

ZIP ini menambahkan migration baru:

```text
database/migrations/2026_06_04_000001_update_stok_periode_tracking.php
```

Migration ini akan:

- menambahkan kolom `tanggal` pada `stok_periode`,
- menghapus unique constraint barang+periode agar input baru bisa menjadi baris history,
- menambahkan index `id_barang + tanggal` untuk ambil data 30 hari terakhir.
