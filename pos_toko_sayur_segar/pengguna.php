<?php
require __DIR__.'/config.php';require_admin();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim($_POST['nama']);$username=trim($_POST['username']);$password=$_POST['password']??'';$role=$_POST['role']==='admin'?'admin':'kasir';
 if(strlen($password)<6){flash('error','Password minimal 6 karakter.');redirect('pengguna.php');}
 try{$q=$pdo->prepare("INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)");$q->execute([$nama,$username,password_hash($password,PASSWORD_DEFAULT),$role]);flash('success','Pengguna berhasil ditambahkan.');}catch(PDOException $e){flash('error','Username sudah digunakan.');}
 redirect('pengguna.php');
}
$rows=$pdo->query("SELECT id_user,nama,username,role,created_at FROM users ORDER BY id_user")->fetchAll();
$pageTitle='Pengguna';include __DIR__.'/partials/header.php';?>
<div class="page-head"><div><p class="eyebrow">AKSES SISTEM</p><h1>Pengguna</h1><p class="muted">Kelola akun admin dan kasir.</p></div></div>
<div class="split-layout"><section class="content-card form-card"><h2>Tambah pengguna</h2><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Nama lengkap</label><input name="nama" required><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" minlength="6" required><label>Hak akses</label><select name="role"><option value="kasir">Kasir</option><option value="admin">Admin</option></select><button class="btn primary full">Buat akun</button></form></section>
<section class="content-card"><h2>Daftar pengguna</h2><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Hak akses</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><b><?=e($r['nama'])?></b></td><td><?=e($r['username'])?></td><td><span class="role-pill"><?=ucfirst(e($r['role']))?></span></td></tr><?php endforeach;?></tbody></table></div></section></div>
<?php include __DIR__.'/partials/footer.php';?>
