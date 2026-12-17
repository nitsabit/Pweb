<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/auth.php';
require_admin();
require_once __DIR__.'/../includes/functions.php';

$page_title = 'Data Pendaftar';
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $like = '%'.$q.'%';
    $st = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE nama LIKE ? OR sekolah_asal LIKE ? OR alamat LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($st, "sss", $like, $like, $like);
    mysqli_stmt_execute($st);
    $result = mysqli_stmt_get_result($st);
} else {
    $result = mysqli_query($db, "SELECT * FROM calon_siswa ORDER BY id DESC");
}

require __DIR__.'/layout/header.php';
?>
<style>
.applicant-photo-cell{width:76px}
.applicant-photo-link{display:inline-flex;text-decoration:none}
.applicant-photo{width:54px;height:66px;object-fit:cover;object-position:center 25%;border-radius:8px;border:1px solid #e2e7ef;background:#f1f4f8;display:block}
.applicant-no-photo{width:54px;height:66px;border-radius:8px;border:1px dashed #cbd3df;background:#f7f8fb;color:#8b96a7;display:flex;align-items:center;justify-content:center;text-align:center;font-size:9px;line-height:1.3;padding:4px}
.applicant-name{font-weight:700;color:#24334b}
</style>

<div class="admin-card">
 <div class="card-heading">
  <h2>Semua calon siswa</h2>
  <span class="stat-label"><?= mysqli_num_rows($result) ?> data</span>
 </div>

 <form method="get" style="display:flex;gap:9px;margin-bottom:18px;flex-wrap:wrap">
  <input class="form-control" style="max-width:420px" name="q" value="<?= e($q) ?>" placeholder="Cari nama, sekolah asal, atau alamat">
  <button class="admin-btn admin-btn-primary">Cari</button>
  <?php if($q!==''): ?><a class="admin-btn admin-btn-muted" href="pendaftar.php">Reset</a><?php endif; ?>
 </form>

 <div class="admin-table-wrap">
  <table class="admin-table">
   <thead>
    <tr>
     <th>Foto</th>
     <th>Nama</th>
     <th>Sekolah asal</th>
     <th>Jenis kelamin</th>
     <th>Agama</th>
     <th>Dokumen</th>
     <th>Aksi</th>
    </tr>
   </thead>
   <tbody>
   <?php if(mysqli_num_rows($result)): while($s=mysqli_fetch_assoc($result)): ?>
    <tr>
     <td class="applicant-photo-cell">
      <?php if(!empty($s['foto'])): ?>
       <a class="applicant-photo-link" href="../uploads/foto/<?= e(rawurlencode(basename($s['foto']))) ?>" target="_blank" rel="noopener" title="Lihat foto ukuran penuh">
        <img class="applicant-photo" src="../uploads/foto/<?= e(rawurlencode(basename($s['foto']))) ?>" alt="Foto <?= e($s['nama']) ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <span class="applicant-no-photo" style="display:none">Foto<br>tidak ditemukan</span>
       </a>
      <?php else: ?>
       <span class="applicant-no-photo">Belum ada<br>foto</span>
      <?php endif; ?>
     </td>
     <td><span class="applicant-name"><?= e($s['nama']) ?></span></td>
     <td><?= e($s['sekolah_asal']) ?></td>
     <td><?= e($s['jenis_kelamin']) ?></td>
     <td><?= e($s['agama']) ?></td>
     <td>
      <?php if(!empty($s['berkas'])): ?>
       <a href="../uploads/berkas/<?= e(rawurlencode(basename($s['berkas']))) ?>" target="_blank" rel="noopener">Lihat PDF</a>
      <?php else: ?>—<?php endif; ?>
     </td>
     <td>
      <a class="small-btn small-edit" href="../form-edit.php?id=<?= (int)$s['id'] ?>">Edit</a>
      <form style="display:inline" method="post" action="../hapus.php" onsubmit="return confirm('Yakin hapus data ini?')">
       <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
       <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
       <button class="small-btn small-delete">Hapus</button>
      </form>
     </td>
    </tr>
   <?php endwhile; else: ?>
    <tr><td colspan="7">Data tidak ditemukan.</td></tr>
   <?php endif; ?>
   </tbody>
  </table>
 </div>
</div>
<?php require __DIR__.'/layout/footer.php'; ?>
