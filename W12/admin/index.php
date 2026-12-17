<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/auth.php';require_admin();
$page_title='Dashboard';
$totalPendaftar=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) total FROM calon_siswa"))['total'];
$totalBerita=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) total FROM berita"))['total'];
$totalTerbit=(int)mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) total FROM berita WHERE status='terbit'"))['total'];
$recent=mysqli_query($db,"SELECT id,nama,sekolah_asal FROM calon_siswa ORDER BY id DESC LIMIT 6");
require __DIR__.'/layout/header.php';
?>
<p class="welcome-line">Selamat datang, <b><?= e($_SESSION['admin_username']??'Admin') ?></b>. Berikut ringkasan aktivitas PPDB SMK Nusantara.</p>
<div class="stat-grid">
 <div class="stat-card"><div class="stat-label">TOTAL PENDAFTAR</div><div class="stat-number"><?= $totalPendaftar ?></div><div class="stat-note">Seluruh calon siswa yang masuk</div></div>
 <div class="stat-card"><div class="stat-label">TOTAL KONTEN</div><div class="stat-number"><?= $totalBerita ?></div><div class="stat-note">Berita dan pengumuman</div></div>
 <div class="stat-card"><div class="stat-label">KONTEN TERBIT</div><div class="stat-number"><?= $totalTerbit ?></div><div class="stat-note">Konten yang tampil di website</div></div>
</div>
<div class="admin-card">
 <div class="card-heading"><h2>Pendaftar Terbaru</h2><a class="admin-btn admin-btn-primary" href="pendaftar.php">Lihat semua pendaftar →</a></div>
 <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Nama calon siswa</th><th>Sekolah asal</th><th>Aksi</th></tr></thead><tbody>
 <?php if(mysqli_num_rows($recent)):while($s=mysqli_fetch_assoc($recent)): ?><tr><td><?= e($s['nama']) ?></td><td><?= e($s['sekolah_asal']) ?></td><td><a class="admin-btn admin-btn-muted" href="pendaftar.php?q=<?= rawurlencode($s['nama']) ?>">Detail</a></td></tr><?php endwhile;else: ?><tr><td colspan="3">Belum ada pendaftar.</td></tr><?php endif; ?>
 </tbody></table></div>
</div>
<?php require __DIR__.'/layout/footer.php'; ?>
