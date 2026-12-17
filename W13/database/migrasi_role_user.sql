-- Jalankan satu kali pada database pendaftaran_siswa.
-- Semua akun admin yang sudah ada otomatis mendapat role Admin.
ALTER TABLE admin_users
  ADD COLUMN role ENUM('Admin','Pegawai','Pengurus') NOT NULL DEFAULT 'Admin';
