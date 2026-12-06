CREATE DATABASE IF NOT EXISTS db_pos_sayur_segar
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pos_sayur_segar;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(120) NOT NULL,
    satuan VARCHAR(30) NOT NULL DEFAULT 'ikat',
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
      REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE transaksi (
    id_transaksi BIGINT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(40) NOT NULL UNIQUE,
    id_user INT NOT NULL,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(14,2) NOT NULL DEFAULT 0,
    bayar DECIMAL(14,2) NOT NULL DEFAULT 0,
    kembalian DECIMAL(14,2) NOT NULL DEFAULT 0,
    metode_bayar ENUM('tunai') NOT NULL DEFAULT 'tunai',
    CONSTRAINT fk_transaksi_user FOREIGN KEY (id_user)
      REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_transaksi (
    id_detail BIGINT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi BIGINT NOT NULL,
    id_produk INT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(14,2) NOT NULL,
    CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi)
      REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk)
      REFERENCES produk(id_produk) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori) VALUES
('Sayuran Daun'), ('Sayuran Buah'), ('Umbi-umbian'), ('Bumbu Dapur');

-- Akun demo: password admin123 dan kasir123.
-- Hash dibuat dengan password_hash() PHP (bcrypt).
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$12$O0TzC4pSVRf.qeeum5SwW.OOOly718cOLDJZiX72OyMFvnXcv4O/.', 'admin'),
('Kasir Toko', 'kasir', '$2y$12$J5eb9GYIuv4BNe/qr3rQLuFaakqx18azezF9EmuCwIHWYhX2YEe0S', 'kasir');

INSERT INTO produk (id_kategori, nama_produk, satuan, harga, stok) VALUES
(1, 'Bayam', 'ikat', 3000, 35),
(1, 'Kangkung', 'ikat', 3000, 40),
(1, 'Sawi Hijau', 'ikat', 4000, 25),
(2, 'Tomat', 'kg', 12000, 20),
(2, 'Cabai Merah', 'kg', 35000, 10),
(2, 'Terong', 'kg', 10000, 18),
(3, 'Kentang', 'kg', 16000, 20),
(3, 'Wortel', 'kg', 14000, 22),
(4, 'Bawang Merah', 'kg', 32000, 12),
(4, 'Bawang Putih', 'kg', 30000, 14);
