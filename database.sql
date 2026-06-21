CREATE DATABASE IF NOT EXISTS fuzzy_restock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fuzzy_restock;

DROP TABLE IF EXISTS riwayat_prediksi;
DROP TABLE IF EXISTS stok_periode;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS toko;
DROP TABLE IF EXISTS aturan_fuzzy;

CREATE TABLE toko (
    id_toko BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_toko VARCHAR(100) NOT NULL,
    kode_toko VARCHAR(30) NOT NULL UNIQUE,
    alamat VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    toko_id BIGINT UNSIGNED NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role VARCHAR(30) NOT NULL DEFAULT 'pemilik_toko',
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_users_toko FOREIGN KEY (toko_id) REFERENCES toko(id_toko) ON DELETE SET NULL
);

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
);

CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
);

CREATE TABLE barang (
    id_barang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    toko_id BIGINT UNSIGNED NULL,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_barang_toko FOREIGN KEY (toko_id) REFERENCES toko(id_toko) ON DELETE SET NULL,
    INDEX idx_barang_toko (toko_id)
);

CREATE TABLE stok_periode (
    id_stok BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_barang BIGINT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    periode_bulan CHAR(7) NOT NULL,
    stok_awal INT NOT NULL DEFAULT 0,
    barang_masuk INT NOT NULL DEFAULT 0,
    barang_keluar INT NOT NULL DEFAULT 0,
    stok_akhir INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_stok_barang FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE,
    INDEX idx_barang_tanggal (id_barang, tanggal)
);

CREATE TABLE aturan_fuzzy (
    id_rule BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_rule VARCHAR(10) NOT NULL,
    penjualan VARCHAR(20) NOT NULL,
    stok VARCHAR(20) NOT NULL,
    hasil_restock VARCHAR(20) NOT NULL,
    kondisi_rule TEXT NOT NULL,
    hasil_rule VARCHAR(50) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE riwayat_prediksi (
    id_prediksi BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_barang BIGINT UNSIGNED NOT NULL,
    id_stok BIGINT UNSIGNED NULL,
    periode_bulan CHAR(7) NOT NULL,
    penjualan INT NOT NULL,
    stok INT NOT NULL,
    max_penjualan INT NOT NULL DEFAULT 100,
    max_stok INT NOT NULL DEFAULT 100,
    max_restock INT NOT NULL DEFAULT 100,
    hasil_restock DECIMAL(10,2) NOT NULL,
    kategori_restock VARCHAR(20) NOT NULL,
    derajat_json JSON NULL,
    rules_json JSON NULL,
    agregasi_json JSON NULL,
    tanggal DATETIME NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_prediksi_barang FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE,
    CONSTRAINT fk_prediksi_stok FOREIGN KEY (id_stok) REFERENCES stok_periode(id_stok) ON DELETE SET NULL
);

INSERT INTO toko (id_toko, nama_toko, kode_toko, alamat, created_at, updated_at) VALUES
(1, 'Toko Pusat', 'PUSAT', 'Akun admin semua toko', NOW(), NOW()),
(2, 'Berkah MartToko', 'BERKAH', 'Cabang Berkah MartToko', NOW(), NOW()),
(3, 'AmanahRezeki', 'AMANAH', 'Cabang AmanahRezeki', NOW(), NOW()),
(4, 'Barokah Abadi', 'BAROKAH', 'Cabang Barokah Abadi', NOW(), NOW());

INSERT INTO users (id, toko_id, name, email, role, email_verified_at, password, remember_token, created_at, updated_at) VALUES
(1, 1, 'Admin Fuzzy Restock', 'admin@fuzzyrestock.test', 'admin', NULL, '$2y$12$s6bSaD7jFD2NXtfZL02b7uJ1IH46sxXoj7n.W7yJnDZzKmgwb7MFK', NULL, NOW(), NOW()),
(2, 2, 'Pemilik Berkah MartToko', 'berkahmarttoko@fuzzyrestock.test', 'pemilik_toko', NULL, '$2y$12$s6bSaD7jFD2NXtfZL02b7uJ1IH46sxXoj7n.W7yJnDZzKmgwb7MFK', NULL, NOW(), NOW()),
(3, 3, 'Pemilik AmanahRezeki', 'amanahrezeki@fuzzyrestock.test', 'pemilik_toko', NULL, '$2y$12$s6bSaD7jFD2NXtfZL02b7uJ1IH46sxXoj7n.W7yJnDZzKmgwb7MFK', NULL, NOW(), NOW()),
(4, 4, 'Pemilik Barokah Abadi', 'barokahabadi@fuzzyrestock.test', 'pemilik_toko', NULL, '$2y$12$s6bSaD7jFD2NXtfZL02b7uJ1IH46sxXoj7n.W7yJnDZzKmgwb7MFK', NULL, NOW(), NOW());

INSERT INTO barang (id_barang, toko_id, nama_barang, kategori, stok, harga, created_at, updated_at) VALUES
(1, 2, 'Contoh Barang Berkah MartToko', 'Makanan', 20, 15000, NOW(), NOW()),
(2, 3, 'Contoh Barang AmanahRezeki', 'Minuman', 35, 12000, NOW(), NOW()),
(3, 4, 'Contoh Barang Barokah Abadi', 'Kebutuhan Harian', 12, 18000, NOW(), NOW());

INSERT INTO stok_periode (id_stok, id_barang, tanggal, periode_bulan, stok_awal, barang_masuk, barang_keluar, stok_akhir, created_at, updated_at) VALUES
(1, 1, DATE_FORMAT(NOW(), '%Y-%m-01'), DATE_FORMAT(NOW(), '%Y-%m'), 50, 55, 85, 20, NOW(), NOW()),
(2, 2, DATE_FORMAT(NOW(), '%Y-%m-01'), DATE_FORMAT(NOW(), '%Y-%m'), 50, 55, 70, 35, NOW(), NOW()),
(3, 3, DATE_FORMAT(NOW(), '%Y-%m-01'), DATE_FORMAT(NOW(), '%Y-%m'), 50, 55, 93, 12, NOW(), NOW());

INSERT INTO aturan_fuzzy (kode_rule, penjualan, stok, hasil_restock, kondisi_rule, hasil_rule, created_at, updated_at) VALUES
('R1','tinggi','sedikit','banyak','IF Penjualan Tinggi AND Stok Sedikit THEN Restock Banyak','Restock Banyak',NOW(),NOW()),
('R2','tinggi','sedang','banyak','IF Penjualan Tinggi AND Stok Sedang THEN Restock Banyak','Restock Banyak',NOW(),NOW()),
('R3','tinggi','banyak','sedang','IF Penjualan Tinggi AND Stok Banyak THEN Restock Sedang','Restock Sedang',NOW(),NOW()),
('R4','normal','sedikit','banyak','IF Penjualan Normal AND Stok Sedikit THEN Restock Banyak','Restock Banyak',NOW(),NOW()),
('R5','normal','sedang','sedang','IF Penjualan Normal AND Stok Sedang THEN Restock Sedang','Restock Sedang',NOW(),NOW()),
('R6','normal','banyak','sedikit','IF Penjualan Normal AND Stok Banyak THEN Restock Sedikit','Restock Sedikit',NOW(),NOW()),
('R7','rendah','sedikit','sedang','IF Penjualan Rendah AND Stok Sedikit THEN Restock Sedang','Restock Sedang',NOW(),NOW()),
('R8','rendah','sedang','sedikit','IF Penjualan Rendah AND Stok Sedang THEN Restock Sedikit','Restock Sedikit',NOW(),NOW()),
('R9','rendah','banyak','sedikit','IF Penjualan Rendah AND Stok Banyak THEN Restock Sedikit','Restock Sedikit',NOW(),NOW());
