<?php
require_once 'includes/bootstrap.php';
if (current_user()) redirect(current_user()['role'] === 'panitia' ? 'dashboard.php' : 'index.php');
$errors = []; $nama = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirmation'] ?? '';
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak sama.';
    if (!$errors) {
        $check = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) $errors[] = 'Email sudah digunakan. Silakan login.';
    }
    if (!$errors) {
        $insert = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'peserta')");
        $insert->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user'] = ['id_user' => (int)$pdo->lastInsertId(), 'nama' => $nama, 'email' => $email, 'role' => 'peserta'];
        set_flash('Akun berhasil dibuat. Sekarang kamu bisa mendaftar acara.');
        redirect('index.php#daftar-acara');
    }
}
$flash = get_flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Buat Akun Peserta</title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/auth.css"></head>
<body class="auth-page"><main class="auth-layout"><section class="auth-aside"><a class="public-brand" href="index.php"><span class="brand-mark">PA</span><span>Portal Acara</span></a><div><span class="eyebrow">PESERTA ACARA</span><h1>Satu akun untuk<br><em>ikut acara pilihanmu.</em></h1><p>Buat akun peserta terlebih dahulu. Gunakan email yang sama saat melakukan pendaftaran.</p></div><small>PORTAL PENDAFTARAN ACARA</small></section>
<section class="auth-main"><a href="index.php" class="back-link">← Kembali ke halaman acara</a><div class="auth-form-wrap"><span class="eyebrow">MULAI DI SINI</span><h2>Buat akun peserta</h2><p class="form-intro">Isi data akun yang akan digunakan untuk mendaftar acara.</p>
<?php if ($flash): ?><div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<?php if ($errors): ?><div class="notice error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" class="auth-form" data-validate-password><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Nama lengkap<input name="nama" value="<?= e($nama) ?>" required autocomplete="name" placeholder="Nama sesuai identitas"></label>
<label>Email<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email" placeholder="nama@email.com"></label>
<label>Password<div class="password-field"><input type="password" name="password" id="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter"><button type="button" class="toggle-password" data-target="password">Lihat</button></div></label>
<label>Konfirmasi password<div class="password-field"><input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ulangi password"><button type="button" class="toggle-password" data-target="password_confirmation">Lihat</button></div></label>
<button class="button button-green button-wide" type="submit">Buat akun peserta</button></form><p class="auth-switch">Sudah punya akun? <a href="login.php">Login di sini</a></p></div></section></main><script src="assets/js/auth.js"></script></body></html>
