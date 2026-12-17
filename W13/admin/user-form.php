<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/auth.php';require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;$editing=$id>0;$err='';$row=['username'=>'','role'=>'Pegawai'];
if($editing){$s=mysqli_prepare($db,"SELECT id,username,role FROM admin_users WHERE id=?");mysqli_stmt_bind_param($s,"i",$id);mysqli_stmt_execute($s);$row=mysqli_fetch_assoc(mysqli_stmt_get_result($s));if(!$row)die('Akun tidak ditemukan.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$username=trim($_POST['username']??'');$role=$_POST['role']??'';$password=$_POST['password']??'';
 if(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$username))$err='Username harus 4–60 karakter (huruf, angka, titik, garis bawah, atau strip).';
 elseif(!in_array($role,['Admin','Pegawai','Pengurus'],true))$err='Role tidak valid.';
 elseif(!$editing&&strlen($password)<8)$err='Password minimal 8 karakter.';
 elseif($editing&&$id===(int)$_SESSION['admin_id']&&$role!=='Admin')$err='Kamu tidak dapat menurunkan role akun yang sedang digunakan.';
 else{
  $dup=mysqli_prepare($db,"SELECT id FROM admin_users WHERE username=? AND id<>?");mysqli_stmt_bind_param($dup,"si",$username,$id);mysqli_stmt_execute($dup);
  if(mysqli_fetch_assoc(mysqli_stmt_get_result($dup)))$err='Username sudah digunakan.';
  else{
   if($editing && $row['role']==='Admin' && $role!=='Admin'){
    $ac=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS n FROM admin_users WHERE role='Admin'"))['n'];
    if($ac<=1)$err='Akun Admin terakhir tidak dapat diturunkan rolenya.';
   }
   if(!$err && $editing){
    if($password!==''){if(strlen($password)<8)$err='Password minimal 8 karakter.';else{$hash=password_hash($password,PASSWORD_DEFAULT);$up=mysqli_prepare($db,"UPDATE admin_users SET username=?,role=?,password_hash=? WHERE id=?");mysqli_stmt_bind_param($up,"sssi",$username,$role,$hash,$id);mysqli_stmt_execute($up);}}
    else{$up=mysqli_prepare($db,"UPDATE admin_users SET username=?,role=? WHERE id=?");mysqli_stmt_bind_param($up,"ssi",$username,$role,$id);mysqli_stmt_execute($up);}
   }elseif(!$err){$hash=password_hash($password,PASSWORD_DEFAULT);$up=mysqli_prepare($db,"INSERT INTO admin_users(username,password_hash,role) VALUES(?,?,?)");mysqli_stmt_bind_param($up,"sss",$username,$hash,$role);mysqli_stmt_execute($up);}
   if(!$err){if($editing&&$id===(int)$_SESSION['admin_id']){$_SESSION['admin_username']=$username;$_SESSION['admin_role']=$role;}header('Location: users.php');exit;}
  }
 }
 $row=['username'=>$username,'role'=>$role];
}
$page_title=$editing?'Ubah Pengguna':'Tambah Pengguna';require __DIR__.'/layout/header.php';
?>
<div class="admin-card" style="max-width:680px"><h2><?= e($page_title) ?></h2><?php if($err): ?><p class="alert"><?= e($err) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Username</label><input class="form-control" name="username" value="<?= e($row['username']) ?>" required minlength="4" maxlength="60">
<label style="display:block;margin-top:15px">Role</label><select class="form-control" name="role" required><?php foreach(['Admin','Pegawai','Pengurus'] as $r): ?><option value="<?= e($r) ?>" <?= $row['role']===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?></select>
<label style="display:block;margin-top:15px">Password <?= $editing?'(kosongkan jika tidak ingin mengganti)':'' ?></label><input class="form-control" type="password" name="password" <?= $editing?'':'required' ?> minlength="8" autocomplete="new-password">
<p class="stat-note">Password minimal 8 karakter. Berikan username dan password kepada pemilik akun secara pribadi.</p>
<button class="admin-btn admin-btn-primary">Simpan</button> <a class="admin-btn admin-btn-muted" href="users.php">Batal</a></form></div>
<?php require __DIR__.'/layout/footer.php'; ?>
