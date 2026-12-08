<?php require_once __DIR__ . '/auth.php'; require_login(); $page = basename($_SERVER['PHP_SELF']); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title ?? 'LaundryCrafty') ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app"><aside class="sidebar"><a class="brand" href="index.php"><span class="brand-icon">✦</span><span>Laundry<span class="brand-light">Crafty</span><small>LAUNDRY MANAGEMENT</small></span></a>
<div class="side-label">MENU UTAMA</div><nav>
<a class="<?= $page==='index.php'?'active':'' ?>" href="index.php">▦ <span>Dashboard</span></a>
<a class="<?= $page==='pelanggan.php'?'active':'' ?>" href="pelanggan.php">♙ <span>Pelanggan</span></a>
<a class="<?= $page==='layanan.php'?'active':'' ?>" href="layanan.php">✧ <span>Layanan</span></a>
<a class="<?= $page==='transaksi.php'?'active':'' ?>" href="transaksi.php">▤ <span>Transaksi</span></a>
<a class="<?= $page==='laporan.php'?'active':'' ?>" href="laporan.php">▥ <span>Laporan</span></a></nav>
<div class="sidebar-bottom"><div class="avatar"><?= strtoupper(substr(current_user()['username'],0,1)) ?></div><div><b><?= htmlspecialchars(current_user()['username']) ?></b><small><?= htmlspecialchars(current_user()['role']) ?></small></div><a class="logout" href="logout.php" title="Keluar">↗</a></div>
</aside><main class="main"><header class="topbar"><div><span class="eyebrow">WORKSPACE / LAUNDRYCRAFTY</span><h1><?= htmlspecialchars($title ?? 'Dashboard') ?></h1></div><div class="top-user"><span class="online"></span> Sistem aktif <span class="top-avatar"><?= strtoupper(substr(current_user()['username'],0,1)) ?></span></div></header>
<div class="content">
