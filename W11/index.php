<?php
require 'config/database.php';$title='Dashboard';
$customers=(int)$pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
$orders=(int)$pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$active=(int)$pdo->query("SELECT COUNT(*) FROM transaksi WHERE status='Proses'")->fetchColumn();
$revenue=(float)$pdo->query("SELECT COALESCE(SUM(total_harga),0) FROM transaksi WHERE status IN ('Selesai','Sudah Diambil') AND MONTH(tanggal_masuk)=MONTH(CURDATE()) AND YEAR(tanggal_masuk)=YEAR(CURDATE())")->fetchColumn();
$recent=$pdo->query("SELECT t.*,p.nama,l.nama_layanan FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan JOIN layanan l ON l.id_layanan=t.id_layanan ORDER BY t.id_transaksi DESC LIMIT 6")->fetchAll();
$weekly=$pdo->query("SELECT DATE_FORMAT(tanggal_masuk,'%a') hari, SUM(total_harga) total FROM transaksi WHERE tanggal_masuk>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) GROUP BY tanggal_masuk ORDER BY tanggal_masuk")->fetchAll();
$max=max(array_column($weekly,'total')?:[1]);require 'includes/header.php';
?>
<div class="welcome"><div><h2>Halo, <?=htmlspecialchars(current_user()['username'])?>! ✨</h2><p>Ini ringkasan aktivitas LaundryCrafty hari ini.</p></div><a class="btn" href="transaksi.php?action=add">＋ Transaksi Baru</a></div>
<div class="stats">
<div class="stat"><div class="stat-top">Total Pelanggan <span class="stat-icon">♙</span></div><strong><?=$customers?></strong><small>Data pelanggan terdaftar</small></div>
<div class="stat"><div class="stat-top">Total Transaksi <span class="stat-icon">▤</span></div><strong><?=$orders?></strong><small>Seluruh transaksi tercatat</small></div>
<div class="stat"><div class="stat-top">Sedang Diproses <span class="stat-icon">◷</span></div><strong><?=$active?></strong><small>Pesanan perlu ditangani</small></div>
<div class="stat"><div class="stat-top">Pendapatan Bulan Ini <span class="stat-icon">↗</span></div><strong style="font-size:22px">Rp <?=number_format($revenue,0,',','.')?></strong><small>Transaksi selesai / diambil</small></div>
</div>
<div class="grid-two"><section class="panel"><div class="panel-head"><h3>Transaksi Terbaru</h3><a class="muted" href="transaksi.php">Lihat semua →</a></div><div class="table-wrap"><table><thead><tr><th>PELANGGAN</th><th>LAYANAN</th><th>TANGGAL</th><th>TOTAL</th><th>STATUS</th></tr></thead><tbody><?php if(!$recent):?><tr><td colspan="5" class="empty">Belum ada transaksi. Yuk buat transaksi pertama!</td></tr><?php endif;?><?php foreach($recent as $r):?><tr><td><b><?=htmlspecialchars($r['nama'])?></b></td><td><?=htmlspecialchars($r['nama_layanan'])?></td><td><?=date('d M Y',strtotime($r['tanggal_masuk']))?></td><td class="amount">Rp <?=number_format($r['total_harga'],0,',','.')?></td><td><span class="pill <?=strtolower(str_replace(' ','',$r['status']))?>"><?=htmlspecialchars($r['status'])?></span></td></tr><?php endforeach;?></tbody></table></div></section>
<section class="panel"><div class="panel-head"><h3>Aktivitas Pendapatan</h3><span class="muted">7 hari terakhir</span></div><div class="bar-list"><?php if(!$weekly):?><div class="empty">Data pendapatan akan muncul setelah transaksi dibuat.</div><?php else: foreach($weekly as $w):?><div class="bar-row"><span><?=htmlspecialchars($w['hari'])?></span><div class="bar"><i style="width:<?=max(3,($w['total']/$max)*100)?>%"></i></div><b><?=number_format($w['total']/1000,0)?>k</b></div><?php endforeach;endif;?></div><div class="chart-note">* Grafik berdasarkan tanggal transaksi yang tercatat.</div></section></div>
<?php require 'includes/footer.php'; ?>
