<header class="public-header">
  <a class="public-brand" href="index.php"><span class="brand-mark">PA</span><span>Portal Acara</span></a>
  <nav>
    <a href="index.php#daftar-acara">Daftar acara</a>
    <?php if (current_user() && current_user()['role'] === 'peserta'): ?>
      <a href="riwayat.php">Pendaftaran saya</a>
      <form action="logout.php" method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="nav-button">Keluar</button></form>
    <?php elseif (current_user() && current_user()['role'] === 'panitia'): ?>
      <a href="dashboard.php">Panel panitia</a>
      <form action="logout.php" method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="nav-button">Keluar</button></form>
    <?php else: ?>
      <a href="login.php">Login</a><a class="nav-cta" href="register.php">Buat akun</a>
    <?php endif; ?>
  </nav>
</header>
