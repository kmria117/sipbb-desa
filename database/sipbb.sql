CREATE DATABASE IF NOT EXISTS sipbb;
USE sipbb;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- 2. Tabel Wajib Pajak
CREATE TABLE IF NOT EXISTS wajib_pajak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nop VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    dusun VARCHAR(50) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    nominal_pbb DECIMAL(12,2) NOT NULL,
    status_distribusi ENUM('Sudah Diterima', 'Belum Diterima') NOT NULL,
    tanggal_distribusi DATE NULL
);

-- 3. Tabel Pembayaran
CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    wajib_pajak_id INT NOT NULL,
    tahun INT NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    tanggal_bayar DATE NOT NULL,
    status ENUM('Lunas', 'Belum Lunas') NOT NULL,
    FOREIGN KEY (wajib_pajak_id) REFERENCES wajib_pajak(id) ON DELETE CASCADE
);

-- Insert Data Akun Default (Password: admin123)
INSERT INTO users (nama, username, password) VALUES 
('Admin Desa', 'admin', '$2y$10$Uo2F3bX80hC8Ie1W6Fw6EOfT5NphvWj1G.Qz.qfWhxXvG3WpB6G8.');