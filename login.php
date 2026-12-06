<?php
require_once 'includes/bootstrap.php';
if (current_user()) redirect(current_user()['role'] === 'panitia' ? 'dashboard.php' : 'index.php');
$errors = []; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id_user, nama, email, password, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        $errors[] = 'Email atau password salah.';
    } else {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        redirect($user['role'] === 'panitia' ? 'dashboard.php' : 'index.php');
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login</title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/auth.css"></head>
<body class="auth-page"><main class="auth-layout"><section class="auth-aside"><a class="public-brand" href="index.php"><span class="brand-mark">PA</span><span>Portal Acara</span></a><div><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk untuk<br><em>lanjut beraktivitas.</em></h1><p>Peserta dapat melihat pendaftaran. Panitia dapat mengelola acara dan data peserta.</p></div><small>PORTAL PENDAFTARAN ACARA</small></section>
<section class="auth-main"><a href="index.php" class="back-link">← Kembali ke halaman acara</a><div class="auth-form-wrap"><span class="eyebrow">PORTAL AKUN</span><h2>Login</h2><p class="form-intro">Masukkan email dan password akunmu.</p>
<?php if ($errors): ?><div class="notice error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="username" placeholder="nama@email.com"></label>
<label>Password<div class="password-field"><input type="password" name="password" id="password" required autocomplete="current-password" placeholder="Masukkan password"><button type="button" class="toggle-password" data-target="password">Lihat</button></div></label>
<button class="button button-green button-wide" type="submit">Masuk ke akun</button></form><p class="auth-switch">Belum punya akun peserta? <a href="register.php">Daftar sekarang</a></p>
<div class="demo-credentials"><b>Akun panitia awal</b><span>Email: panitia@acara.test</span><span>Password: Panitia123!</span></div></div></section></main><script src="assets/js/auth.js"></script></body></html>
