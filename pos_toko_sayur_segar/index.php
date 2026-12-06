<?php
require __DIR__ . '/config.php';
require_login();
$me = current_user();
$today = date('Y-m-d');
$summary = $pdo->prepare("SELECT COUNT(*) jumlah, COALESCE(SUM(total),0) omzet FROM transaksi WHERE DATE(tanggal)=?");
$summary->execute([$today]); $todayData = $summary->fetch();
$stock = (int)$pdo->query("SELECT COUNT(*) FROM produk WHERE stok <= 5")->fetchColumn();
$productCount = (int)$pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$recent = $pdo->query("SELECT t.*, u.nama AS kasir FROM transaksi t JOIN users u ON u.id_user=t.id_user ORDER BY t.id_transaksi DESC LIMIT 6")->fetchAll();
$pageTitle = 'Dashboard';
include __DIR__ . '/partials/header.php';
?>
<div class="page-head"><div><p class="eyebrow">RINGKASAN TOKO</p><h1>Dashboard</h1><p class="muted">Pantau aktivitas penjualan Toko Sayur Segar hari ini.</p></div><span class="date-chip"><?=date('d M Y')?></span></div>
<div class="stats-grid">
<div class="stat-card"><span class="stat-icon green">🧾</span><span class="stat-label">Transaksi hari ini</span><strong><?=$todayData['jumlah']?></strong><small>Transaksi tercatat</small></div>
<div class="stat-card"><span class="stat-icon yellow">💰</span><span class="stat-label">Omzet hari ini</span><strong><?=rupiah($todayData['omzet'])?></strong><small>Total penjualan tunai</small></div>
<div class="stat-card"><span class="stat-icon blue">🥬</span><span class="stat-label">Jenis produk</span><strong><?=$productCount?></strong><small>Produk terdaftar</small></div>
<div class="stat-card"><span class="stat-icon red">⚠️</span><span class="stat-label">Stok menipis</span><strong><?=$stock?></strong><small>Produk dengan stok ≤ 5</small></div>
</div>
<div class="content-card"><div class="section-head"><div><h2>Transaksi terbaru</h2><p class="muted">Enam transaksi terakhir yang masuk ke sistem.</p></div><a class="text-link" href="laporan.php">Lihat laporan →</a></div>
<div class="table-wrap"><table><thead><tr><th>Kode transaksi</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th></th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td><b><?=e($r['kode_transaksi'])?></b></td><td><?=date('d/m/Y H:i',strtotime($r['tanggal']))?></td><td><?=e($r['kasir'])?></td><td><?=rupiah($r['total'])?></td><td><a class="text-link" href="struk.php?id=<?=$r['id_transaksi']?>">Detail</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
