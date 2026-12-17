<?php
require_once "config.php";require_once "includes/functions.php";$page_title='Berita & Pengumuman';require "includes/header.php";
$r=mysqli_query($db,"SELECT id,judul,ringkasan,gambar,tipe,created_at FROM berita WHERE status='terbit' ORDER BY created_at DESC");
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Informasi sekolah</span><h1>Berita & Pengumuman</h1><p>Informasi terbaru dari SMK Nusantara.</p></div></section><section class="section"><div class="container"><div class="program-grid">
<?php if(mysqli_num_rows($r)):while($x=mysqli_fetch_assoc($r)): ?><article class="program-card"><?php if($x['gambar']): ?><img src="uploads/berita/<?= e(rawurlencode($x['gambar'])) ?>" alt="" style="width:100%;height:180px;object-fit:cover;border-radius:5px"><?php endif; ?><span class="section-kicker"><?= e(strtoupper($x['tipe'])) ?> · <?= e(date('d M Y',strtotime($x['created_at']))) ?></span><h3><?= e($x['judul']) ?></h3><p><?= e($x['ringkasan']) ?></p><a class="small-btn small-edit" href="berita-detail.php?id=<?= (int)$x['id'] ?>">Baca selengkapnya →</a></article><?php endwhile;else: ?><p>Belum ada berita atau pengumuman yang diterbitkan.</p><?php endif; ?>
</div></div></section><?php require "includes/footer.php"; ?>
