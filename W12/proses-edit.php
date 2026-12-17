<?php
require_once "config.php"; require_once "includes/functions.php"; require_once "admin/auth.php"; require_admin(); require_once "includes/upload.php";
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('admin/pendaftar.php'); verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT); $nama=trim($_POST['nama']??''); $alamat=trim($_POST['alamat']??'');
$jk=$_POST['jenis_kelamin']??''; $agama=$_POST['agama']??''; $sekolah=trim($_POST['sekolah_asal']??'');
if(!$id||$nama===''||$alamat===''||$sekolah===''||!in_array($jk,['laki-laki','perempuan'],true)||!in_array($agama,['Islam','Kristen','Katolik','Hindu','Budha','Konghucu','Lainnya'],true)) die('Data tidak valid.');
$q=mysqli_prepare($db,"SELECT foto,berkas FROM calon_siswa WHERE id=?"); mysqli_stmt_bind_param($q,"i",$id); mysqli_stmt_execute($q); $old=mysqli_fetch_assoc(mysqli_stmt_get_result($q));
if(!$old) die('Data siswa tidak ditemukan.');
$nf=null;$nb=null;
try{
 $nf=save_upload('foto','foto'); $nb=save_upload('berkas','berkas'); $foto=$nf?:$old['foto']; $berkas=$nb?:$old['berkas'];
 $u=mysqli_prepare($db,"UPDATE calon_siswa SET nama=?,alamat=?,jenis_kelamin=?,agama=?,sekolah_asal=?,foto=?,berkas=? WHERE id=?");
 mysqli_stmt_bind_param($u,"sssssssi",$nama,$alamat,$jk,$agama,$sekolah,$foto,$berkas,$id); mysqli_stmt_execute($u);
 if($nf) delete_upload($old['foto'],'foto'); if($nb) delete_upload($old['berkas'],'berkas'); redirect('admin/pendaftar.php');
}catch(Throwable $e){delete_upload($nf,'foto');delete_upload($nb,'berkas');die('Gagal menyimpan perubahan: '.e($e->getMessage()));}
