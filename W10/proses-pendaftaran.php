<?php
require_once "config.php";
require_once "includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('form-daftar.php');
}
verify_csrf();

$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

$allowed_jk = ['laki-laki', 'perempuan'];
$allowed_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu', 'Lainnya'];

if ($nama === '' || $alamat === '' || $sekolah === '' ||
    mb_strlen($nama) > 64 || mb_strlen($alamat) > 255 || mb_strlen($sekolah) > 64 ||
    !in_array($jk, $allowed_jk, true) || !in_array($agama, $allowed_agama, true)) {
    die('Data tidak valid. <a href="form-daftar.php">Kembali ke formulir</a>');
}

$stmt = mysqli_prepare($db, "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
mysqli_stmt_execute($stmt);
redirect('pendaftaran-berhasil.php');
