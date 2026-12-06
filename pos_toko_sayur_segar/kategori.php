<?php
require __DIR__.'/config.php';require_admin();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(($_POST['action']??'')==='save'){try{$name=trim($_POST['nama_kategori']);$id=(int)($_POST['id_kategori']??0);if($id){$q=$pdo->prepare("UPDATE kategori SET nama_kategori=? WHERE id_kategori=?");$q->execute([$name,$id]);}else{$q=$pdo->prepare("INSERT INTO kategori(nama_kategori) VALUES(?)");$q->execute([$name]);}flash('success','Kategori berhasil disimpan.');}catch(PDOException $e){flash('error','Nama kategori sudah digunakan.');}}
 if(($_POST['action']??'')==='delete'){try{$q=$pdo->prepare("DELETE FROM kategori WHERE id_kategori=?");$q->execute([(int)$_POST['id_kategori']]);flash('success','Kategori dihapus.');}catch(PDOException $e){flash('error','Kategori tidak dapat dihapus karena masih digunakan produk.');}}
 redirect('kategori.php');
}
$edit=null;if(isset($_GET['edit'])){$q=$pdo->prepare("SELECT * FROM kategori WHERE id_kategori=?");$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$rows=$pdo->query("SELECT k.*,COUNT(p.id_produk) jumlah_produk FROM kategori k LEFT JOIN produk p ON p.id_kategori=k.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori")->fetchAll();
$pageTitle='Kategori';include __DIR__.'/partials/header.php';?>
<div class="page-head"><div><p class="eyebrow">PENGELOMPOKAN</p><h1>Kategori Produk</h1><p class="muted">Atur kelompok sayuran agar produk lebih mudah dikelola.</p></div></div>
<div class="split-layout"><section class="content-card form-card"><h2><?=$edit?'Edit kategori':'Tambah kategori'?></h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id_kategori" value="<?=e($edit['id_kategori']??'')?>"><label>Nama kategori</label><input name="nama_kategori" required value="<?=e($edit['nama_kategori']??'')?>" placeholder="Contoh: Sayuran Daun"><button class="btn primary full">Simpan kategori</button></form></section>
<section class="content-card"><h2>Daftar kategori</h2><div class="table-wrap"><table><thead><tr><th>Nama kategori</th><th>Jumlah produk</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><b><?=e($r['nama_kategori'])?></b></td><td><?=$r['jumlah_produk']?> produk</td><td class="actions"><a class="text-link" href="?edit=<?=$r['id_kategori']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus kategori?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_kategori" value="<?=$r['id_kategori']?>"><button class="link-danger">Hapus</button></form></td></tr><?php endforeach;?></tbody></table></div></section></div>
<?php include __DIR__.'/partials/footer.php';?>
