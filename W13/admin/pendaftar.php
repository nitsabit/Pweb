<?php
require_once __DIR__.'/../config.php'; require_once __DIR__.'/auth.php'; require_viewer();
$page_title='Data Pendaftar'; $q=trim($_GET['q']??'');
if($q!==''){$like='%'.$q.'%';$st=mysqli_prepare($db,"SELECT * FROM calon_siswa WHERE nama LIKE ? OR sekolah_asal LIKE ? OR alamat LIKE ? ORDER BY id DESC");mysqli_stmt_bind_param($st,"sss",$like,$like,$like);mysqli_stmt_execute($st);$result=mysqli_stmt_get_result($st);}
else{$result=mysqli_query($db,"SELECT * FROM calon_siswa ORDER BY id DESC");}
require __DIR__.'/layout/header.php';
?>
<style>.app-photo{width:52px;height:64px;object-fit:cover;border-radius:7px;border:1px solid #dfe5ed;background:#f3f5f8}.no-photo{width:52px;height:64px;border:1px dashed #cbd3df;border-radius:7px;display:grid;place-items:center;text-align:center;font-size:9px;color:#8792a3;padding:3px}</style>
<div class="admin-card"><div class="card-heading"><h2>Semua calon siswa</h2><span class="stat-label"><?= mysqli_num_rows($result) ?> data</span></div>
<form method="get" style="display:flex;gap:9px;margin-bottom:18px;flex-wrap:wrap"><input class="form-control" style="max-width:420px" name="q" value="<?= e($q) ?>" placeholder="Cari nama, sekolah asal, atau alamat"><button class="admin-btn admin-btn-primary">Cari</button><?php if($q!==''): ?><a class="admin-btn admin-btn-muted" href="pendaftar.php">Reset</a><?php endif; ?></form>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Foto</th><th>Nama</th><th>Sekolah asal</th><th>Jenis kelamin</th><th>Agama</th><th>Dokumen</th><th>Aksi</th></tr></thead><tbody>
<?php if(mysqli_num_rows($result)):while($s=mysqli_fetch_assoc($result)): ?><tr><td><?php if(!empty($s['foto'])): ?><a href="../uploads/foto/<?= e(rawurlencode(basename($s['foto']))) ?>" target="_blank" rel="noopener"><img class="app-photo" src="../uploads/foto/<?= e(rawurlencode(basename($s['foto']))) ?>" alt="Foto <?= e($s['nama']) ?>" loading="lazy"></a><?php else: ?><span class="no-photo">Belum ada foto</span><?php endif; ?></td>
<td><?= e($s['nama']) ?></td><td><?= e($s['sekolah_asal']) ?></td><td><?= e($s['jenis_kelamin']) ?></td><td><?= e($s['agama']) ?></td><td><?php if(!empty($s['berkas'])): ?><a href="../uploads/berkas/<?= e(rawurlencode(basename($s['berkas']))) ?>" target="_blank" rel="noopener">Lihat PDF</a><?php else: ?>—<?php endif; ?></td>
<td><?php if(in_array(current_role(),['Admin','Pegawai'],true)): ?><a class="small-btn small-edit" href="../form-edit.php?id=<?= (int)$s['id'] ?>">Edit</a><?php endif; ?> <?php if(current_role()==='Admin'): ?><form style="display:inline" method="post" action="../hapus.php" onsubmit="return confirm('Yakin hapus data ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="small-btn small-delete">Hapus</button></form><?php endif; ?><?php if(current_role()==='Pengurus'): ?><span class="stat-label">Lihat saja</span><?php endif; ?></td></tr><?php endwhile;else: ?><tr><td colspan="7">Data tidak ditemukan.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__.'/layout/footer.php'; ?>
