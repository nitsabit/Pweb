<?php
require_once "config.php";require_once "includes/functions.php";require_once "admin/auth.php";require_staff();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id)die('ID tidak valid.');
$st=mysqli_prepare($db,"SELECT * FROM calon_siswa WHERE id=?");mysqli_stmt_bind_param($st,"i",$id);mysqli_stmt_execute($st);$data=mysqli_fetch_assoc(mysqli_stmt_get_result($st));if(!$data)die('Data tidak ditemukan.');
$page_title='Edit Data Siswa';require "admin/layout/header.php";
?>
<div class="admin-card"><h2>Edit Data Siswa</h2><form action="proses-edit.php" method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$data['id'] ?>"><div class="form-grid">
<div class="form-group"><label>Nama</label><input class="form-control" name="nama" maxlength="64" value="<?= e($data['nama']) ?>" required></div>
<div class="form-group"><label>Sekolah asal</label><input class="form-control" name="sekolah_asal" maxlength="64" value="<?= e($data['sekolah_asal']) ?>" required></div>
<div class="form-group full"><label>Alamat</label><textarea class="form-control" name="alamat" maxlength="255" required><?= e($data['alamat']) ?></textarea></div>
<div class="form-group"><label>Jenis kelamin</label><select class="form-control" name="jenis_kelamin"><option value="laki-laki" <?= $data['jenis_kelamin']==='laki-laki'?'selected':'' ?>>Laki-laki</option><option value="perempuan" <?= $data['jenis_kelamin']==='perempuan'?'selected':'' ?>>Perempuan</option></select></div>
<div class="form-group"><label>Agama</label><select class="form-control" name="agama"><?php foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu','Lainnya'] as $a): ?><option <?= $data['agama']===$a?'selected':'' ?>><?= e($a) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Ganti pasfoto</label><input class="form-control" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="form-group"><label>Ganti dokumen PDF</label><input class="form-control" type="file" name="berkas" accept=".pdf"></div>
</div><button class="admin-btn admin-btn-primary">Simpan perubahan</button> <a class="admin-btn admin-btn-muted" href="admin/pendaftar.php">Batal</a></form></div>
<?php require "admin/layout/footer.php"; ?>
