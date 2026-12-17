<?php
require_once __DIR__.'/../config.php'; require_once __DIR__.'/auth.php'; require_viewer();
$page_title='Dashboard';
$totalPendaftar=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) total FROM calon_siswa"))['total'];
$totalBerita=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) total FROM berita"))['total'];
$recent=mysqli_query($db,"SELECT id,nama,sekolah_asal FROM calon_siswa ORDER BY id DESC LIMIT 6");
require __DIR__.'/layout/header.php';
?>
<p class="welcome-line">Selamat datang, <b><?= e($_SESSION['admin_username']) ?></b>. Kamu masuk sebagai <b><?= e(current_role()) ?></b>.</p>
<div class="stat-grid"><div class="stat-card"><div class="stat-label">TOTAL PENDAFTAR</div><div class="stat-number"><?= $totalPendaftar ?></div><div class="stat-note">Seluruh calon siswa terdaftar</div></div>
<?php if(current_role()==='Admin'): ?><div class="stat-card"><div class="stat-label">TOTAL BERITA</div><div class="stat-number"><?= $totalBerita ?></div><div class="stat-note">Berita dan pengumuman website</div></div><?php endif; ?></div>
<div class="admin-card"><div class="card-heading"><h2>Pendaftar Terbaru</h2><div style="display:flex;gap:8px;flex-wrap:wrap"><a class="admin-btn admin-btn-muted" href="laporan-pdf.php" target="_blank" rel="noopener">Cetak Laporan PDF</a><a class="admin-btn admin-btn-primary" href="pendaftar.php">Lihat semua →</a></div></div>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Nama calon siswa</th><th>Sekolah asal</th></tr></thead><tbody>
<?php if(mysqli_num_rows($recent)):while($s=mysqli_fetch_assoc($recent)): ?><tr><td><?= e($s['nama']) ?></td><td><?= e($s['sekolah_asal']) ?></td></tr><?php endwhile;else: ?><tr><td colspan="2">Belum ada pendaftar.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/layout/footer.php'; ?>
