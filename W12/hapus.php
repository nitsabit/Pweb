<?php
require_once "config.php";require_once "includes/functions.php";require_once "admin/auth.php";require_admin();require_once "includes/upload.php";
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('admin/pendaftar.php');verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if(!$id)die('ID tidak valid.');
$q=mysqli_prepare($db,"SELECT foto,berkas FROM calon_siswa WHERE id=?");mysqli_stmt_bind_param($q,"i",$id);mysqli_stmt_execute($q);$old=mysqli_fetch_assoc(mysqli_stmt_get_result($q));
$d=mysqli_prepare($db,"DELETE FROM calon_siswa WHERE id=?");mysqli_stmt_bind_param($d,"i",$id);mysqli_stmt_execute($d);
if($old){delete_upload($old['foto'],'foto');delete_upload($old['berkas'],'berkas');}redirect('admin/pendaftar.php');
