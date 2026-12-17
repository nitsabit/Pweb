<?php
require_once __DIR__.'/../config.php';require_once __DIR__.'/auth.php';require_admin();
$page_title='Kelola Pengguna';
$users=mysqli_query($db,"SELECT id,username,role FROM admin_users ORDER BY username");
require __DIR__.'/layout/header.php';
?>
<div class="admin-card"><div class="card-heading"><h2>Akun pengguna panel</h2><a class="admin-btn admin-btn-primary" href="user-form.php">+ Tambah pengguna</a></div>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Username</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
<?php while($u=mysqli_fetch_assoc($users)): ?><tr><td><?= e($u['username']) ?><?= (int)$u['id']===(int)$_SESSION['admin_id']?' (akun kamu)':'' ?></td><td><?= e($u['role']) ?></td><td><a class="small-btn small-edit" href="user-form.php?id=<?= (int)$u['id'] ?>">Ubah</a><?php if((int)$u['id']!==(int)$_SESSION['admin_id']): ?> <form style="display:inline" method="post" action="user-delete.php" onsubmit="return confirm('Hapus akun ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="small-btn small-delete">Hapus</button></form><?php endif; ?></td></tr><?php endwhile; ?>
</tbody></table></div><p class="stat-note">Admin dapat membuat akun Pegawai dan Pengurus serta mengatur ulang password.</p></div>
<?php require __DIR__.'/layout/footer.php'; ?>
