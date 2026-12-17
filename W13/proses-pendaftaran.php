<?php
require_once "config.php"; require_once "includes/functions.php"; require_once "includes/upload.php";
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('form-daftar.php');
verify_csrf();
$nama=trim($_POST['nama']??''); $alamat=trim($_POST['alamat']??''); $jk=$_POST['jenis_kelamin']??'';
$agama=$_POST['agama']??''; $sekolah=trim($_POST['sekolah_asal']??'');
if($nama===''||$alamat===''||$sekolah===''||mb_strlen($nama)>64||mb_strlen($alamat)>255||mb_strlen($sekolah)>64||
 !in_array($jk,['laki-laki','perempuan'],true)||!in_array($agama,['Islam','Kristen','Katolik','Hindu','Budha','Konghucu','Lainnya'],true)){
 $_SESSION['form_error']='Data tidak valid. Periksa kembali formulir.'; redirect('form-daftar.php');
}
$foto=null;$berkas=null;
try{
 $foto=save_upload('foto','foto'); $berkas=save_upload('berkas','berkas');
 $st=mysqli_prepare($db,"INSERT INTO calon_siswa(nama,alamat,jenis_kelamin,agama,sekolah_asal,foto,berkas) VALUES(?,?,?,?,?,?,?)");
 mysqli_stmt_bind_param($st,"sssssss",$nama,$alamat,$jk,$agama,$sekolah,$foto,$berkas); mysqli_stmt_execute($st);
 redirect('pendaftaran-berhasil.php');
}catch(Throwable $e){
 delete_upload($foto,'foto'); delete_upload($berkas,'berkas');
 $_SESSION['form_error']=$e instanceof RuntimeException?$e->getMessage():'Pendaftaran gagal. Pastikan SQL migrasi sudah dijalankan.';
 redirect('form-daftar.php');
}
