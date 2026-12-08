<?php
require_once "config.php";
require_once "includes/functions.php";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); die('ID tidak valid.'); }
$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$data) { http_response_code(404); die('Data siswa tidak ditemukan.'); }
$page_title = "Edit Data Siswa";
require "includes/header.php";
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Panel administrasi</span><h1>Edit Data Siswa</h1><p>Perbarui informasi calon peserta didik.</p></div></section>
<section class="section"><div class="container"><div class="content-card">
<form action="proses-edit.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
    <div class="form-grid">
        <div class="form-group"><label>Nama lengkap *</label><input class="form-control" name="nama" maxlength="64" value="<?= e($data['nama']) ?>" required></div>
        <div class="form-group"><label>Sekolah asal *</label><input class="form-control" name="sekolah_asal" maxlength="64" value="<?= e($data['sekolah_asal']) ?>" required></div>
        <div class="form-group full"><label>Alamat *</label><textarea class="form-control" name="alamat" rows="3" maxlength="255" required><?= e($data['alamat']) ?></textarea></div>
        <div class="form-group"><label>Jenis kelamin *</label><select class="form-control" name="jenis_kelamin" required>
            <option value="laki-laki" <?= $data['jenis_kelamin']==='laki-laki'?'selected':'' ?>>Laki-laki</option>
            <option value="perempuan" <?= $data['jenis_kelamin']==='perempuan'?'selected':'' ?>>Perempuan</option>
        </select></div>
        <div class="form-group"><label>Agama *</label><select class="form-control" name="agama" required>
            <?php foreach (['Islam','Kristen','Katolik','Hindu','Budha','Konghucu','Lainnya'] as $a): ?>
                <option value="<?= e($a) ?>" <?= $data['agama']===$a?'selected':'' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select></div>
    </div>
    <button class="btn btn-navy" type="submit">Simpan perubahan</button>
    <a class="btn btn-light" href="list-siswa.php">Batal</a>
</form>
</div></div></section>
<?php require "includes/footer.php"; ?>
