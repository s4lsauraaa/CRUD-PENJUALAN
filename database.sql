-- Membuat database
CREATE DATABASE IF NOT EXISTS penjualan_db;

-- Menggunakan database
USE penjualan_db;

-- Membuat tabel penjualan
CREATE TABLE IF NOT EXISTS penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL,
    harga INT NOT NULL,
    total INT NOT NULL
);

-- Contoh data awal
INSERT INTO penjualan (tanggal,nama_barang,jumlah,harga,total) VALUES
('2025-03-01','Laptop',1,8000000,8000000),
('2025-03-02','Mouse',2,150000,300000),
('2025-03-03','Keyboard',1,250000,250000);