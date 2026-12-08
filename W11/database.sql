CREATE DATABASE IF NOT EXISTS laundrycrafty CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundrycrafty;
CREATE TABLE IF NOT EXISTS pelanggan (
 id_pelanggan INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, alamat TEXT, no_hp VARCHAR(20), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS layanan (
 id_layanan INT AUTO_INCREMENT PRIMARY KEY, nama_layanan VARCHAR(80) NOT NULL, harga_per_kg DECIMAL(12,2) NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS transaksi (
 id_transaksi INT AUTO_INCREMENT PRIMARY KEY, id_pelanggan INT NOT NULL, id_layanan INT NOT NULL,
 tanggal_masuk DATE NOT NULL, tanggal_selesai DATE NULL, berat DECIMAL(8,2) NOT NULL,
 total_harga DECIMAL(12,2) NOT NULL, status ENUM('Proses','Selesai','Sudah Diambil','Batal') DEFAULT 'Proses',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
 FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
);
CREATE TABLE IF NOT EXISTS user (
 id_user INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('admin','kasir') DEFAULT 'admin'
);
INSERT INTO layanan(nama_layanan,harga_per_kg) SELECT 'Cuci Kering',7000 WHERE NOT EXISTS(SELECT 1 FROM layanan WHERE nama_layanan='Cuci Kering');
INSERT INTO layanan(nama_layanan,harga_per_kg) SELECT 'Cuci Setrika',9000 WHERE NOT EXISTS(SELECT 1 FROM layanan WHERE nama_layanan='Cuci Setrika');
INSERT INTO layanan(nama_layanan,harga_per_kg) SELECT 'Express',13000 WHERE NOT EXISTS(SELECT 1 FROM layanan WHERE nama_layanan='Express');
