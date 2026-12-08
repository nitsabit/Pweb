<?php
require_once "config.php";
require_once "includes/functions.php";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('list-siswa.php');
verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

$allowed_jk = ['laki-laki', 'perempuan'];
$allowed_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu', 'Lainnya'];
if (!$id || $nama === '' || $alamat === '' || $sekolah === '' ||
    mb_strlen($nama) > 64 || mb_strlen($alamat) > 255 || mb_strlen($sekolah) > 64 ||
    !in_array($jk, $allowed_jk, true) || !in_array($agama, $allowed_agama, true)) {
    die('Data tidak valid. <a href="list-siswa.php">Kembali</a>');
}
$stmt = mysqli_prepare($db, "UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama, $alamat, $jk, $agama, $sekolah, $id);
mysqli_stmt_execute($stmt);
redirect('list-siswa.php');
