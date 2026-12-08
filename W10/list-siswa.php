<?php
require_once "config.php";
require_once "includes/functions.php";
$page_title = "Data Pendaftar";
$result = mysqli_query($db, "SELECT * FROM calon_siswa ORDER BY id DESC");
$total = mysqli_num_rows($result);
require "includes/header.php";
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Panel administrasi</span><h1>Data Pendaftar</h1><p>Daftar calon peserta didik yang tersimpan di database.</p></div></section>
<section class="section"><div class="container">
    <div class="stat-row">
        <div class="stat-box"><span>Total pendaftar</span><strong><?= $total ?></strong></div>
        <div class="stat-box"><span>Status database</span><strong style="font-size:20px">Terhubung</strong></div>
        <div class="stat-box"><span>Tahun ajaran</span><strong style="font-size:20px">2026/2027</strong></div>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:16px;flex-wrap:wrap">
        <h2 style="font:700 25px 'Playfair Display',serif;color:var(--navy);margin:0">Daftar calon siswa</h2>
        <a class="btn btn-navy" href="form-daftar.php">+ Tambah pendaftar</a>
    </div>
    <div class="table-shell"><table class="data-table">
        <thead><tr><th>ID</th><th>Nama</th><th>Alamat</th><th>Jenis kelamin</th><th>Agama</th><th>Sekolah asal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($total): while ($s = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= (int)$s['id'] ?></td><td><strong><?= e($s['nama']) ?></strong></td><td><?= e($s['alamat']) ?></td>
                <td><?= e($s['jenis_kelamin']) ?></td><td><?= e($s['agama']) ?></td><td><?= e($s['sekolah_asal']) ?></td>
                <td><div class="table-actions">
                    <a class="small-btn small-edit" href="form-edit.php?id=<?= (int)$s['id'] ?>">Edit</a>
                    <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                        <button class="small-btn small-delete" type="submit">Hapus</button>
                    </form>
                </div></td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--muted)">Belum ada data pendaftar.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <p class="help-text" style="margin-top:12px">Catatan: halaman ini belum dilindungi login admin. Jangan unggah ke hosting publik sebelum menambahkan autentikasi.</p>
</div></section>
<?php require "includes/footer.php"; ?>
