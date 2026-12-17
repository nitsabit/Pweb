<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/auth.php';require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST') {header('Location: users.php');exit;}
verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if(!$id||(int)$id===(int)$_SESSION['admin_id'])die('Tidak dapat menghapus akun yang sedang digunakan.');
$chk=mysqli_query($db,"SELECT COUNT(*) AS n FROM admin_users WHERE role='Admin'");$adminCount=(int)mysqli_fetch_assoc($chk)['n'];
$s=mysqli_prepare($db,"SELECT role FROM admin_users WHERE id=?");mysqli_stmt_bind_param($s,"i",$id);mysqli_stmt_execute($s);$target=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if($target&&$target['role']==='Admin'&&$adminCount<=1)die('Akun Admin terakhir tidak boleh dihapus.');
$d=mysqli_prepare($db,"DELETE FROM admin_users WHERE id=?");mysqli_stmt_bind_param($d,"i",$id);mysqli_stmt_execute($d);
header('Location: users.php');exit;
