<?php
require __DIR__ . '/config.php';
if (current_user()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $account = $stmt->fetch();
    if ($account && password_verify($_POST['password'] ?? '', $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id_user' => $account['id_user'],
            'nama' => $account['nama'],
            'username' => $account['username'],
            'role' => $account['role']
        ];
        redirect('index.php');
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | SayurSegar POS</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body"><div class="login-card">
<div class="brand-mark">🌿</div><p class="eyebrow">TOKO SAYUR SEGAR</p><h1>Selamat datang</h1><p class="muted">Masuk untuk mengelola penjualan toko.</p>
<?php if ($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username</label><input name="username" required autofocus placeholder="Masukkan username">
<label>Password</label><input type="password" name="password" required placeholder="Masukkan password">
<button class="btn primary full">Masuk ke Sistem</button></form>
<div class="demo"><b>Akun demo</b><br>Admin: admin / admin123<br>Kasir: kasir / kasir123</div>
</div></body></html>
