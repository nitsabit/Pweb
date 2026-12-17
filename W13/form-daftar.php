<?php
require_once "includes/functions.php";
$page_title="Formulir PPDB"; require "includes/header.php";
?>
<section class="page-hero"><div class="container"><span class="eyebrow">PPDB 2026/2027</span><h1>Formulir Pendaftaran</h1><p>Isi data diri dan unggah dokumen calon siswa.</p></div></section>
<section class="section"><div class="container"><div class="content-card">
<?php if(!empty($_SESSION['form_error'])): ?><div class="alert"><?= e($_SESSION['form_error']); unset($_SESSION['form_error']); ?></div><?php endif; ?>
<form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid">
<div class="form-group"><label>Nama lengkap *</label><input class="form-control" name="nama" maxlength="64" required></div>
<div class="form-group"><label>Sekolah asal *</label><input class="form-control" name="sekolah_asal" maxlength="64" required></div>
<div class="form-group full"><label>Alamat *</label><textarea class="form-control" name="alamat" maxlength="255" required></textarea></div>
<div class="form-group"><label>Jenis kelamin *</label><select class="form-control" name="jenis_kelamin" required><option value="">Pilih</option><option value="laki-laki">Laki-laki</option><option value="perempuan">Perempuan</option></select></div>
<div class="form-group"><label>Agama *</label><select class="form-control" name="agama" required><option value="">Pilih</option><?php foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu','Lainnya'] as $a): ?><option><?= e($a) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Pasfoto (JPG/PNG/WEBP, maks. 2 MB)</label><input class="form-control" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"></div>
<div class="form-group"><label>Berkas pendukung (PDF, maks. 5 MB)</label><input class="form-control" type="file" name="berkas" accept=".pdf"></div>
</div><p class="help-text">Foto dan PDF opsional. Unggah dokumen sesuai arahan sekolah.</p>
<button class="btn btn-navy">Kirim pendaftaran ↗</button></form>
</div></div></section>
<?php require "includes/footer.php"; ?>
