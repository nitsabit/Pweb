<?php
require_once __DIR__.'/../config.php'; require_once __DIR__.'/../includes/functions.php';
$n=(int)mysqli_fetch_row(mysqli_query($db,"SELECT COUNT(*) FROM admin_users"))[0];
if($n>0) die('Admin sudah dibuat. Hapus file setup.php lalu <a href="login.php">login</a>.');
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 if(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$u)||strlen($p)<12) $msg='Username 4-60 karakter dan password minimal 12 karakter.';
 else{$hash=password_hash($p,PASSWORD_DEFAULT);$s=mysqli_prepare($db,"INSERT INTO admin_users(username,password_hash) VALUES(?,?)");mysqli_stmt_bind_param($s,"ss",$u,$hash);mysqli_stmt_execute($s);die('Admin berhasil dibuat. Hapus file admin/setup.php sekarang, lalu <a href="login.php">login</a>.');}
}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="../assets/css/style.css"><body><section class="section"><div class="container"><div class="content-card" style="max-width:500px;margin:auto"><h1>Buat Admin Pertama</h1><p class="help-text">Setelah akun dibuat, hapus file setup.php.</p><?php if($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label>Username</label><input class="form-control" name="username" required></div><div class="form-group"><label>Password (min. 12 karakter)</label><input class="form-control" type="password" name="password" required minlength="12"></div><button class="btn btn-navy">Buat admin</button></form></div></div></section></body></html>
