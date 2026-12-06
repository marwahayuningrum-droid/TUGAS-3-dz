<aside class="sidebar">
  <a class="brand" href="dashboard.php"><span class="brand-mark">PA</span><span>Portal Acara<small>Panel panitia</small></span></a>
  <nav class="side-nav">
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>"><span>▦</span> Ringkasan acara</a>
  </nav>
  <div class="sidebar-bottom">
    <div class="admin-profile"><span class="profile-avatar"><?= e(strtoupper(substr(current_user()['nama'], 0, 1))) ?></span><span><?= e(current_user()['nama']) ?><small>Panitia</small></span></div>
    <form action="logout.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="logout-link" type="submit">Keluar ↗</button></form>
  </div>
</aside>
