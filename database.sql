CREATE DATABASE IF NOT EXISTS hobbyshop_db;
USE hobbyshop_db;

-- Hapus tabel lama jika ada demi kelancaran impor
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS log_stok;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS users;

-- 1. Tabel Pelanggan
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telepon VARCHAR(15),
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Kategori
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT
);

-- 3. Tabel Produk
CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    stok INT DEFAULT 0 NOT NULL,
    produsen VARCHAR(50),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);

-- 4. Tabel Pesanan
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_bayar DECIMAL(12, 2) DEFAULT 0.00,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE
);

-- 5. Tabel Detail Pesanan
CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT,
    id_produk INT,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
);

-- 6. Tabel Log Stok
CREATE TABLE log_stok (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT,
    stok_lama INT,
    stok_baru INT,
    waktu_perubahan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Tabel User Keamanan (Password: admin123)
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100)
);

-- ==========================================
-- VIEW (STORED IN MYSQL)
-- ==========================================

CREATE OR REPLACE VIEW v_katalog_produk AS
SELECT 
    p.id_produk,
    p.nama_produk,
    k.nama_kategori,
    p.harga,
    p.stok,
    p.produsen,
    CASE 
        WHEN p.stok = 0 THEN 'Habis (Pre-Order Only)'
        WHEN p.stok < 5 THEN 'Stok Sedikit'
        ELSE 'Tersedia'
    END AS status_ketersediaan
FROM produk p
LEFT JOIN kategori k ON p.id_kategori = k.id_kategori;

CREATE OR REPLACE VIEW v_laporan_bulanan AS
SELECT 
    DATE_FORMAT(tanggal_pesanan, '%Y-%m') AS bulan,
    COUNT(id_pesanan) AS jumlah_transaksi,
    SUM(total_bayar) AS total_pendapatan
FROM pesanan
GROUP BY DATE_FORMAT(tanggal_pesanan, '%Y-%m')
ORDER BY bulan DESC;

-- ==========================================
-- TRIGGER (AUTOMATION IN MYSQL)
-- ==========================================

-- Trigger 1 & Integrasi Total Bayar Otomatis
DELIMITER $$
CREATE TRIGGER trigger_proses_item_belanja
AFTER INSERT ON detail_pesanan
FOR EACH ROW
BEGIN
    -- Otomatis kurangi stok produk
    UPDATE produk 
    SET stok = stok - NEW.jumlah
    WHERE id_produk = NEW.id_produk;
    
    -- Akumulasi total belanja ke tabel induk pesanan
    UPDATE pesanan 
    SET total_bayar = total_bayar + (NEW.jumlah * NEW.harga_satuan)
    WHERE id_pesanan = NEW.id_pesanan;
END$$

-- Trigger Diskon Otomatis 10% jika Belanjaan >= 1.500.000
CREATE TRIGGER trigger_otomatis_diskon
BEFORE UPDATE ON pesanan
FOR EACH ROW
BEGIN
    IF NEW.total_bayar >= 1500000 AND OLD.total_bayar < 1500000 THEN
        SET NEW.total_bayar = NEW.total_bayar * 0.90;
    END IF;
END$$

-- Trigger 2: Log Perubahan Stok
CREATE TRIGGER trigger_log_perubahan_stok
AFTER UPDATE ON produk
FOR EACH ROW
BEGIN
    IF OLD.stok <> NEW.stok THEN
        INSERT INTO log_stok (id_produk, stok_lama, stok_baru)
        VALUES (OLD.id_produk, OLD.stok, NEW.stok);
    END IF;
END$$
DELIMITER ;

-- SEEDING DATA AWAL

INSERT INTO pelanggan (nama, email, telepon) VALUES 
('Seto', 'Seto19@gmail.com', '08123456789'),
('Akiba', 'Akibatrip@gmail.com', '08987654321');

INSERT INTO kategori (nama_kategori, deskripsi) VALUES 
('Action Figure', 'Scale figure, Nendoroid, dan Figma'),
('Model Kit', 'Gundam (Gunpla) dan mecha model kits lainnya'),
('Light Novel', 'Buku novel ringan terjemahan resmi');

INSERT INTO produk (id_kategori, nama_produk, harga, stok, produsen) VALUES 
(1, 'Nendoroid Yoisaki Kanade', 950000, 10, 'Good Smile Company'),
(2, 'MG 1/100 Nu Gundam Ver.Ka', 1200000, 8, 'Bandai'),
(1, '1/7 Scale Figure Rem: Crystal Dress', 4500000, 2, 'eStream'),
(3, 'Toradora!', 90000, 5, 'Dengeki Bunko');

INSERT INTO users (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$wI68yY87wB6V81Z2rI6oIuX7B4i6b8rRGeW3Wf0W1G5CqJ8X7N7G.', 'Admin UGM Hobbyshop');