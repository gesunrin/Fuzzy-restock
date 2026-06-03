CREATE DATABASE IF NOT EXISTS fuzzy_restock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fuzzy_restock;

CREATE TABLE barang (
    id_barang BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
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
