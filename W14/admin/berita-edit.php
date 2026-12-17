<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/../includes/functions.php';require_once __DIR__.'/../includes/upload.php';require_once __DIR__.'/auth.php';require_admin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id)die('ID tidak valid.');
$q=mysqli_prepare($db,"SELECT * FROM berita WHERE id=?");mysqli_stmt_bind_param($q,"i",$id);mysqli_stmt_execute($q);$news=mysqli_fetch_assoc(mysqli_stmt_get_result($q));if(!$news)die('Konten tidak ditemukan.');
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$judul=trim($_POST['judul']??'');$ringkasan=trim($_POST['ringkasan']??'');$isi=trim($_POST['isi']??'');$tipe=$_POST['tipe']??'berita';$status=$_POST['status']??'draft';
if($judul===''||$ringkasan===''||$isi===''||mb_strlen($judul)>180||mb_strlen($ringkasan)>300||!in_array($tipe,['berita','pengumuman'],true)||!in_array($status,['draft','terbit'],true)){$err='Periksa isian konten.';$news=array_merge($news,compact('judul','ringkasan','isi','tipe','status'));}
else{$new=null;try{$new=save_upload('gambar','berita');$img=$new?:$news['gambar'];$u=mysqli_prepare($db,"UPDATE berita SET judul=?,ringkasan=?,isi=?,gambar=?,tipe=?,status=? WHERE id=?");mysqli_stmt_bind_param($u,"ssssssi",$judul,$ringkasan,$isi,$img,$tipe,$status,$id);mysqli_stmt_execute($u);if($new)delete_upload($news['gambar'],'berita');redirect('berita.php');}catch(Throwable $e){delete_upload($new,'berita');$err=$e instanceof RuntimeException?$e->getMessage():'Gagal memperbarui konten.';}}}
$page_title='Edit Berita';require __DIR__.'/layout/header.php';
?>
<div class="admin-card"><h2>Edit Berita / Pengumuman</h2><?php if($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><?php require __DIR__.'/berita-form.php'; ?><button class="btn btn-navy">Simpan perubahan</button> <a class="btn btn-light" href="berita.php">Batal</a></form></div><?php require __DIR__.'/layout/footer.php'; ?>
