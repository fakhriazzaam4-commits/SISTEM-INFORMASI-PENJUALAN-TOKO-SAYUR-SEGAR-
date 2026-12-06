<?php
require __DIR__.'/config.php'; require_admin(); verify_csrf();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action']??'';
    if ($action==='save') {
        $id=(int)($_POST['id_produk']??0); $kategori=(int)$_POST['id_kategori'];
        $nama=trim($_POST['nama_produk']); $satuan=trim($_POST['satuan']); $harga=(float)$_POST['harga']; $stok=(float)$_POST['stok'];
        if($nama===''||$harga<0||$stok<0){flash('error','Data produk tidak valid.');redirect('produk.php');}
        if($id){$q=$pdo->prepare("UPDATE produk SET id_kategori=?,nama_produk=?,satuan=?,harga=?,stok=? WHERE id_produk=?");$q->execute([$kategori,$nama,$satuan,$harga,$stok,$id]);}
        else{$q=$pdo->prepare("INSERT INTO produk(id_kategori,nama_produk,satuan,harga,stok) VALUES(?,?,?,?,?)");$q->execute([$kategori,$nama,$satuan,$harga,$stok]);}
        flash('success','Data produk berhasil disimpan.'); redirect('produk.php');
    }
    if($action==='delete'){try{$q=$pdo->prepare("DELETE FROM produk WHERE id_produk=?");$q->execute([(int)$_POST['id_produk']]);flash('success','Produk berhasil dihapus.');}catch(PDOException $e){flash('error','Produk tidak dapat dihapus karena sudah digunakan dalam transaksi.');}redirect('produk.php');}
}
$edit=null;if(isset($_GET['edit'])){$q=$pdo->prepare("SELECT * FROM produk WHERE id_produk=?");$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$cats=$pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$rows=$pdo->query("SELECT p.*,k.nama_kategori FROM produk p JOIN kategori k ON k.id_kategori=p.id_kategori ORDER BY p.nama_produk")->fetchAll();
$pageTitle='Data Produk';include __DIR__.'/partials/header.php';
?>
<div class="page-head"><div><p class="eyebrow">INVENTARIS</p><h1>Data Produk</h1><p class="muted">Kelola sayuran, harga jual, satuan, dan stok.</p></div></div>
<div class="split-layout"><section class="content-card form-card"><h2><?=$edit?'Edit produk':'Tambah produk'?></h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_produk" value="<?=e($edit['id_produk']??'')?>">
<label>Nama produk</label><input name="nama_produk" required value="<?=e($edit['nama_produk']??'')?>" placeholder="Contoh: Bayam">
<label>Kategori</label><select name="id_kategori" required><?php foreach($cats as $c):?><option value="<?=$c['id_kategori']?>" <?=isset($edit['id_kategori'])&&$edit['id_kategori']==$c['id_kategori']?'selected':''?>><?=e($c['nama_kategori'])?></option><?php endforeach;?></select>
<div class="form-row"><div><label>Satuan</label><input name="satuan" required value="<?=e($edit['satuan']??'ikat')?>"></div><div><label>Harga (Rp)</label><input type="number" min="0" step="1" name="harga" required value="<?=e($edit['harga']??'')?>"></div></div>
<label>Stok</label><input type="number" min="0" step="0.01" name="stok" required value="<?=e($edit['stok']??'0')?>">
<button class="btn primary full">Simpan produk</button><?php if($edit):?><a class="btn light full" href="produk.php">Batal edit</a><?php endif;?></form></section>
<section class="content-card"><div class="section-head"><div><h2>Daftar produk</h2><p class="muted"><?=$rows?count($rows):0?> produk terdaftar</p></div></div><div class="table-wrap"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><b><?=e($r['nama_produk'])?></b><small class="cell-sub"><?=e($r['satuan'])?></small></td><td><?=e($r['nama_kategori'])?></td><td><?=rupiah($r['harga'])?></td><td><span class="stock <?=((float)$r['stok']<=5?'low':'')?>"><?=e($r['stok'])?></span></td><td class="actions"><a class="text-link" href="produk.php?edit=<?=$r['id_produk']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus produk ini?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_produk" value="<?=$r['id_produk']?>"><button class="link-danger">Hapus</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5" class="empty">Belum ada produk.</td></tr><?php endif;?></tbody></table></div></section></div>
<?php include __DIR__.'/partials/footer.php';?>
