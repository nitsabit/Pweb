<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/auth.php';require_admin();require_once __DIR__.'/../includes/functions.php';
$page_title='Berita & Pengumuman';$r=mysqli_query($db,"SELECT id,judul,tipe,status,created_at FROM berita ORDER BY created_at DESC");require __DIR__.'/layout/header.php';
?>
<div class="admin-card"><div class="card-heading"><h2>Konten website</h2><a class="admin-btn admin-btn-primary" href="berita-tambah.php">+ Tulis konten</a></div>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Judul</th><th>Jenis</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
<?php if(mysqli_num_rows($r)):while($x=mysqli_fetch_assoc($r)): ?><tr><td><?= e($x['judul']) ?></td><td><?= e($x['tipe']) ?></td><td><?= e($x['status']) ?></td><td><?= e($x['created_at']) ?></td><td><a class="small-btn small-edit" href="berita-edit.php?id=<?= (int)$x['id'] ?>">Edit</a> <form style="display:inline" method="post" action="berita-hapus.php" onsubmit="return confirm('Hapus konten ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$x['id'] ?>"><button class="small-btn small-delete">Hapus</button></form></td></tr><?php endwhile;else: ?><tr><td colspan="5">Belum ada berita.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/layout/footer.php'; ?>
