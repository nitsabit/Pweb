<?php
require_once "includes/functions.php";
$page_title = "Formulir PPDB";
require "includes/header.php";
?>
<section class="page-hero"><div class="container"><span class="eyebrow">PPDB 2026/2027</span><h1>Formulir Pendaftaran</h1><p>Lengkapi data diri calon peserta didik dengan benar.</p></div></section>
<section class="section">
    <div class="container">
        <div class="content-card">
            <div class="section-heading"><span class="section-kicker">Data calon siswa</span><h2>Mulai pendaftaranmu.</h2><p>Kolom bertanda wajib diisi.</p></div>
            <form action="proses-pendaftaran.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-grid">
                    <div class="form-group"><label for="nama">Nama lengkap *</label><input class="form-control" id="nama" name="nama" maxlength="64" required></div>
                    <div class="form-group"><label for="sekolah_asal">Sekolah asal *</label><input class="form-control" id="sekolah_asal" name="sekolah_asal" maxlength="64" required></div>
                    <div class="form-group full"><label for="alamat">Alamat lengkap *</label><textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="255" required></textarea></div>
                    <div class="form-group"><label for="jenis_kelamin">Jenis kelamin *</label><select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required><option value="">Pilih jenis kelamin</option><option value="laki-laki">Laki-laki</option><option value="perempuan">Perempuan</option></select></div>
                    <div class="form-group"><label for="agama">Agama *</label><select class="form-control" id="agama" name="agama" required><option value="">Pilih agama</option><option>Islam</option><option>Kristen</option><option>Katolik</option><option>Hindu</option><option>Budha</option><option>Konghucu</option><option>Lainnya</option></select></div>
                </div>
                <button class="btn btn-navy" type="submit">Kirim Pendaftaran ↗</button>
                <p class="help-text">Dengan mengirim formulir, pastikan data yang dimasukkan sudah benar.</p>
            </form>
        </div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
