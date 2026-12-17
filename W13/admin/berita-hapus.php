<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/../includes/functions.php';require_once __DIR__.'/../includes/upload.php';require_once __DIR__.'/auth.php';require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('berita.php');verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if(!$id)die('ID tidak valid.');
$q=mysqli_prepare($db,"SELECT gambar FROM berita WHERE id=?");mysqli_stmt_bind_param($q,"i",$id);mysqli_stmt_execute($q);$row=mysqli_fetch_assoc(mysqli_stmt_get_result($q));
$d=mysqli_prepare($db,"DELETE FROM berita WHERE id=?");mysqli_stmt_bind_param($d,"i",$id);mysqli_stmt_execute($d);if($row)delete_upload($row['gambar'],'berita');redirect('berita.php');
