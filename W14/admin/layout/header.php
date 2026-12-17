<?php
$admin_page = basename($_SERVER['PHP_SELF']);
$admin_title = $page_title ?? 'Panel Admin';
$role = current_role();
$admin_base = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? '' : 'admin/';
$site_base = $admin_base === '' ? '../' : '';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($admin_title) ?> | SMK Nusantara</title><link rel="stylesheet" href="<?= $admin_base ?>assets/admin.css"></head><body class="admin-body">
<div class="admin-shell"><aside class="admin-sidebar">
<a class="admin-brand" href="<?= $admin_base ?>index.php"><span class="brand-mark">SN</span><span><b>SMK NUSANTARA</b><small>STAFF PANEL</small></span></a>
<div class="sidebar-caption">MENU UTAMA</div><nav class="admin-nav">
<a class="<?= $admin_page==='index.php'?'active':'' ?>" href="<?= $admin_base ?>index.php"><span>▦</span> Dashboard</a>
<a class="<?= $admin_page==='pendaftar.php'?'active':'' ?>" href="<?= $admin_base ?>pendaftar.php"><span>♙</span> Data Pendaftar</a>
<a class="<?= $admin_page==='laporan-pdf.php'?'active':'' ?>" href="<?= $admin_base ?>laporan-pdf.php"><span>▧</span> Laporan PDF</a>
<?php if($role==='Admin'): ?><a class="<?= in_array($admin_page,['berita.php','berita-tambah.php','berita-edit.php'],true)?'active':'' ?>" href="<?= $admin_base ?>berita.php"><span>▤</span> Berita & Pengumuman</a>
<a class="<?= in_array($admin_page,['users.php','user-form.php'],true)?'active':'' ?>" href="<?= $admin_base ?>users.php"><span>♧</span> Kelola Pengguna</a><?php endif; ?>
</nav><div class="sidebar-bottom"><div class="admin-user"><span class="user-avatar"><?= e(strtoupper(substr($_SESSION['admin_username']??'A',0,1))) ?></span><span><b><?= e($_SESSION['admin_username']??'User') ?></b><small><?= e($role) ?></small></span></div>
<a class="logout-link" href="<?= $admin_base ?>logout.php">↪ Logout</a><a class="site-link" href="<?= $site_base ?>index.php" target="_blank">↗ Lihat Website</a></div></aside>
<main class="admin-main"><header class="admin-topbar"><div><span class="topbar-kicker">SMK NUSANTARA / PANEL PENGGUNA</span><h1><?= e($admin_title) ?></h1></div><span class="topbar-site"><?= e($role) ?></span></header><div class="admin-content">
