FIX MIGRATION stok_periode

Masalah sebelumnya:
Cannot drop index 'stok_periode_id_barang_periode_bulan_unique': needed in a foreign key constraint

Penyebab:
Index unique lama pada kolom id_barang + periode_bulan masih dipakai oleh foreign key id_barang.
Jadi index tidak boleh dihapus sebelum ada index pengganti untuk id_barang.

Perbaikan:
Migration ini membuat index baru id_barang + tanggal terlebih dahulu, baru menghapus unique lama.
Dengan begitu stok_periode bisa dipakai sebagai tracking/history, bukan mengganti data lama.

Cara pakai:
1. Extract ZIP ini.
2. Copy folder database ke C:\laragon\www\fuzzy-restock
3. Pilih Replace file.
4. Jalankan:
   php artisan migrate
