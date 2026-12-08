<?php
$page_title = $page_title ?? 'SMK Nusantara';
$active_page = $active_page ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SMK Nusantara - Membentuk Generasi Cerdas, Berkarakter, dan Berprestasi.">
    <title><?= e($page_title) ?> | SMK Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="SMK Nusantara beranda">
            <span class="brand-mark">SN</span>
            <span><strong>SMK NUSANTARA</strong><small>Sekolah unggul, masa depan gemilang</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a class="<?= $active_page === 'home' ? 'active' : '' ?>" href="index.php">Beranda</a>
            <a href="index.php#tentang">Tentang Kami</a>
            <a href="index.php#program">Akademik</a>
            <a href="index.php#fasilitas">Fasilitas</a>
            <a href="form-daftar.php" class="nav-cta">PPDB 2026/2027 <span>↗</span></a>
        </nav>
    </div>
</header>
<main>
