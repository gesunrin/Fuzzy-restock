# Tambahan Login, Role, Toko, dan Deploy InfinityFree

## Ringkasan perubahan

Fitur login sudah ditambahkan ke project Fuzzy Restock.

Akun demo:

| Akun | Email | Password | Role | Toko |
| --- | --- | --- | --- | --- |
| Admin | admin@fuzzyrestock.test | password123 | admin | Toko Pusat |
| Pemilik Berkah MartToko | berkahmarttoko@fuzzyrestock.test | password123 | pemilik_toko | Berkah MartToko |
| Pemilik AmanahRezeki | amanahrezeki@fuzzyrestock.test | password123 | pemilik_toko | AmanahRezeki |
| Pemilik Barokah Abadi | barokahabadi@fuzzyrestock.test | password123 | pemilik_toko | Barokah Abadi |

Akun pemilik toko hanya melihat data barang, stok, dan prediksi milik tokonya sendiri. Admin bisa melihat semua toko.

## Path terminal Laragon

Buka terminal Laragon, lalu masuk ke folder project:

```bash
cd C:\laragon\www\fuzzy-restock
```

Jalankan setup lokal:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000/login
```

Kalau mau lewat domain Laragon, cukup akses:

```text
http://fuzzy-restock.test/login
```

## File yang ditambahkan/diubah

### File baru

```text
app/Http/Controllers/AuthController.php
app/Models/Toko.php
database/migrations/2026_06_05_000001_add_login_toko_role.php
resources/views/auth/login.blade.php
.env.infinityfree.example
.htaccess
README_LOGIN_DEPLOY.md
```

### File yang diubah

```text
app/Http/Controllers/Controller.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/BarangController.php
app/Http/Controllers/StokPeriodeController.php
app/Http/Controllers/PrediksiController.php
app/Http/Controllers/RiwayatPrediksiController.php
app/Models/User.php
app/Models/Barang.php
database/seeders/DatabaseSeeder.php
resources/views/layouts/app.blade.php
public/css/app-custom.css
routes/web.php
database.sql
.env.example
```

## Deploy InfinityFree

1. Jalankan di lokal dulu:

```bash
cd C:\laragon\www\fuzzy-restock
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

2. Buat database di InfinityFree.
3. Import `database.sql` lewat phpMyAdmin InfinityFree.
4. Upload semua isi project ke folder `htdocs` memakai FTP/File Manager. Folder `vendor` harus ikut ter-upload karena InfinityFree tidak menyediakan terminal untuk menjalankan Composer/Artisan.
5. Copy `.env.infinityfree.example` menjadi `.env`, lalu isi data database InfinityFree:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-kamu.infinityfreeapp.com
DB_HOST=sqlXXX.infinityfree.com
DB_DATABASE=if0_XXXXXXX_fuzzy_restock
DB_USERNAME=if0_XXXXXXX
DB_PASSWORD=password_database_kamu
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

6. Pastikan file `.htaccess` ada di root `htdocs` dan file `public/.htaccess` tetap ada.
7. Buka:

```text
https://domain-kamu.infinityfreeapp.com/login
```

## Isi Google Form buat nyebar link

Judul form:

```text
Uji Coba Website Fuzzy Restock
```

Deskripsi form:

```text
Halo, kami sedang melakukan uji coba website Fuzzy Restock untuk membantu pemilik toko memprediksi kebutuhan restock barang menggunakan metode Fuzzy Mamdani. Mohon isi data berikut untuk mendapatkan link dan akun demo. Data hanya dipakai untuk keperluan uji coba sistem.
```

Pertanyaan form:

1. Nama lengkap — Jawaban singkat — wajib
2. Nama toko/usaha — Jawaban singkat — wajib
3. Nomor WhatsApp — Jawaban singkat — wajib
4. Email — Jawaban singkat — wajib
5. Jenis usaha — Pilihan ganda: Sembako, Makanan/Minuman, Skincare/Kosmetik, Fashion, ATK, Lainnya
6. Apakah pernah mengalami stok habis/kelebihan stok? — Pilihan ganda: Sering, Kadang-kadang, Jarang, Tidak pernah
7. Jumlah jenis barang yang biasa dikelola — Pilihan ganda: 1–10, 11–50, 51–100, Lebih dari 100
8. Mau mencoba website Fuzzy Restock? — Pilihan ganda: Ya, kirimkan linknya; Nanti dulu
9. Masukan atau kendala stok yang sering dialami — Paragraf — opsional

Pesan setelah submit:

```text
Terima kasih. Link website dan akun demo akan dikirim melalui WhatsApp/email. Silakan coba fitur login, data barang, keluar-masuk stok, dan prediksi restock.
```

Template broadcast WhatsApp:

```text
Halo Kak, aku sedang uji coba website Fuzzy Restock untuk prediksi kebutuhan restock barang.

Link: https://domain-kamu.infinityfreeapp.com/login

Akun demo:
Berkah MartToko: berkahmarttoko@fuzzyrestock.test / password123
AmanahRezeki: amanahrezeki@fuzzyrestock.test / password123
Barokah Abadi: barokahabadi@fuzzyrestock.test / password123

Boleh dicoba bagian Data Barang, Keluar-Masuk Stok, dan Prediksi Restock. Setelah itu mohon isi feedback di Google Form ya. Terima kasih 🙏
```
