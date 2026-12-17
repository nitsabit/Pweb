<?php
$server="localhost";
$user="root";
$password=""; // Ganti sesuai password MySQL lokal kamu.
$nama_database="pendaftaran_siswa";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try{$db=mysqli_connect($server,$user,$password,$nama_database);mysqli_set_charset($db,"utf8mb4");}
catch(mysqli_sql_exception $e){http_response_code(500);die("Koneksi database gagal. Periksa config.php dan pastikan MySQL aktif serta database pendaftaran_siswa tersedia.");}
