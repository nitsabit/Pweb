<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/../includes/functions.php';require_once __DIR__.'/../includes/upload.php';require_once __DIR__.'/auth.php';require_admin();
$news=[];$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$judul=trim($_POST['judul']??'');$ringkasan=trim($_POST['ringkasan']??'');$isi=trim($_POST['isi']??'');$tipe=$_POST['tipe']??'berita';$status=$_POST['status']??'draft';$news=compact('judul','ringkasan','isi','tipe','status');
if($judul===''||$ringkasan===''||$isi===''||mb_strlen($judul)>180||mb_strlen($ringkasan)>300||!in_array($tipe,['berita','pengumuman'],true)||!in_array($status,['draft','terbit'],true))$err='Periksa isian konten.';
else{$img=null;try{$img=save_upload('gambar','berita');$s=mysqli_prepare($db,"INSERT INTO berita(judul,ringkasan,isi,gambar,tipe,status) VALUES(?,?,?,?,?,?)");mysqli_stmt_bind_param($s,"ssssss",$judul,$ringkasan,$isi,$img,$tipe,$status);mysqli_stmt_execute($s);redirect('berita.php');}catch(Throwable $e){delete_upload($img,'berita');$err=$e instanceof RuntimeException?$e->getMessage():'Gagal menyimpan. Jalankan SQL migrasi.';}}}
$page_title='Tambah Berita';require __DIR__.'/layout/header.php';
?>
<div class="admin-card"><h2>Tulis Berita / Pengumuman</h2><?php if($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><?php require __DIR__.'/berita-form.php'; ?><button class="btn btn-navy">Simpan</button> <a class="btn btn-light" href="berita.php">Batal</a></form></div><?php require __DIR__.'/layout/footer.php'; ?>
