-- Jalankan SATU KALI pada database pendaftaran_siswa.
-- Kolom nullable menjaga data calon_siswa lama tetap aman.
ALTER TABLE calon_siswa
  ADD COLUMN foto VARCHAR(255) NULL,
  ADD COLUMN berkas VARCHAR(255) NULL;

CREATE TABLE IF NOT EXISTS berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  ringkasan VARCHAR(300) NOT NULL,
  isi TEXT NOT NULL,
  gambar VARCHAR(255) NULL,
  tipe ENUM('berita','pengumuman') NOT NULL DEFAULT 'berita',
  status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status_tanggal(status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
