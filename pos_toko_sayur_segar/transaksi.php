<?php
require __DIR__.'/config.php';require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $items=$_POST['jumlah']??[];$bayar=(float)($_POST['bayar']??0);
 $selected=[];foreach($items as $id=>$qty){$qty=(float)$qty;if($qty>0)$selected[(int)$id]=$qty;}
 if(!$selected){flash('error','Pilih minimal satu produk dan isi jumlahnya.');redirect('transaksi.php');}
 try{
  $pdo->beginTransaction();$total=0;$details=[];
  $ids=array_keys($selected);$marks=implode(',',array_fill(0,count($ids),'?'));
  $q=$pdo->prepare("SELECT * FROM produk WHERE id_produk IN ($marks) FOR UPDATE");$q->execute($ids);$products=$q->fetchAll();$map=[];foreach($products as $p)$map[$p['id_produk']]=$p;
  foreach($selected as $id=>$qty){if(!isset($map[$id]))throw new Exception('Produk tidak ditemukan.');$p=$map[$id];if($qty>(float)$p['stok'])throw new Exception('Stok '.$p['nama_produk'].' tidak mencukupi. Sisa stok: '.$p['stok']);$sub=$qty*(float)$p['harga'];$total+=$sub;$details[]=[$id,$qty,$p['harga'],$sub];}
  if($bayar<$total)throw new Exception('Uang pembayaran kurang dari total belanja.');
  $kode='TRX'.date('YmdHis').random_int(10,99);$q=$pdo->prepare("INSERT INTO transaksi(kode_transaksi,id_user,total,bayar,kembalian,metode_bayar) VALUES(?,?,?,?,?,'tunai')");$q->execute([$kode,current_user()['id_user'],$total,$bayar,$bayar-$total]);$trxId=(int)$pdo->lastInsertId();
  $ins=$pdo->prepare("INSERT INTO detail_transaksi(id_transaksi,id_produk,jumlah,harga,subtotal) VALUES(?,?,?,?,?)");$upd=$pdo->prepare("UPDATE produk SET stok=stok-? WHERE id_produk=?");
  foreach($details as $d){$ins->execute([$trxId,$d[0],$d[1],$d[2],$d[3]]);$upd->execute([$d[1],$d[0]]);}
  $pdo->commit();redirect('struk.php?id='.$trxId);
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('error',$e->getMessage());redirect('transaksi.php');}
}
$products=$pdo->query("SELECT p.*,k.nama_kategori FROM produk p JOIN kategori k ON k.id_kategori=p.id_kategori WHERE p.stok>0 ORDER BY p.nama_produk")->fetchAll();
$pageTitle='Transaksi';include __DIR__.'/partials/header.php';?>
<div class="page-head"><div><p class="eyebrow">KASIR</p><h1>Transaksi Penjualan</h1><p class="muted">Pilih sayuran, masukkan jumlah, lalu proses pembayaran tunai.</p></div></div>
<form method="post" id="saleForm"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="sale-layout"><section class="content-card"><div class="section-head"><div><h2>Pilih produk</h2><p class="muted">Masukkan jumlah barang yang dibeli.</p></div></div><div class="product-grid">
<?php foreach($products as $p):?><label class="product-option"><span class="product-emoji">🥬</span><span class="product-name"><?=e($p['nama_produk'])?></span><small><?=e($p['nama_kategori'])?> · <?=e($p['satuan'])?></small><b><?=rupiah($p['harga'])?></b><span class="available">Stok: <?=e($p['stok'])?></span><input type="number" class="qty-input" name="jumlah[<?=$p['id_produk']?>]" min="0" max="<?=e($p['stok'])?>" step="0.01" value="0" data-price="<?=e($p['harga'])?>" data-name="<?=e($p['nama_produk'])?>"></label><?php endforeach;?>
<?php if(!$products):?><p class="empty">Belum ada produk dengan stok tersedia.</p><?php endif;?></div></section>
<aside class="content-card checkout"><h2>Ringkasan pembayaran</h2><div id="cartLines" class="cart-lines"><p class="muted">Belum ada produk dipilih.</p></div><div class="total-line"><span>Total belanja</span><strong id="grandTotal">Rp 0</strong></div><label>Uang diterima (Rp)</label><input type="number" id="cashInput" name="bayar" min="0" step="1" required placeholder="Masukkan uang pembayaran"><div class="change-line"><span>Kembalian</span><b id="changeValue">Rp 0</b></div><button class="btn primary full" <?=!$products?'disabled':''?> onclick="return confirm('Proses transaksi ini?')">Proses transaksi</button><p class="hint">Pembayaran saat ini menggunakan metode tunai.</p></aside></div></form>
<?php include __DIR__.'/partials/footer.php';?>
