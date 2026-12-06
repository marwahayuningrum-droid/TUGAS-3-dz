<?php
require_once 'includes/bootstrap.php';

$user = current_user();
$isParticipant = $user && $user['role'] === 'peserta';
$registrationStatus = $isParticipant
    ? ', (SELECT p.status FROM peserta p WHERE p.id_acara = a.id_acara AND p.id_user = ? LIMIT 1) AS status_akun'
    : ', NULL AS status_akun';
$sql = "SELECT a.id_acara, a.nama_acara, a.tanggal, a.lokasi, a.kuota,
               COUNT(CASE WHEN p.status = 'terdaftar' THEN p.id_peserta END) AS jumlah_peserta
               {$registrationStatus}
        FROM acara a
        LEFT JOIN peserta p ON p.id_acara = a.id_acara
        GROUP BY a.id_acara, a.nama_acara, a.tanggal, a.lokasi, a.kuota
        ORDER BY a.tanggal ASC";
$eventStmt = $pdo->prepare($sql);
$eventStmt->execute($isParticipant ? [$user['id_user']] : []);
$events = $eventStmt->fetchAll();
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portal Pendaftaran Acara</title>
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/public.css">
</head>
<body class="public-page">
<?php require 'includes/public-nav.php'; ?>
<main class="public-container">
  <section class="hero-public">
    <div class="hero-copy"><span class="eyebrow">PORTAL PENDAFTARAN ACARA</span><h1>Temukan acara.<br><em>Daftar dan hadir.</em></h1><p>Lihat acara yang tersedia, cek kuota, lalu daftarkan akunmu sebagai peserta.</p>
      <?php if (!$user): ?><div class="hero-actions"><a class="button button-light" href="register.php">Buat akun peserta</a><a class="hero-text-link" href="login.php">Sudah punya akun? Login</a></div>
      <?php elseif ($user['role'] === 'peserta'): ?><div class="hero-actions"><a class="button button-light" href="riwayat.php">Lihat pendaftaran saya</a></div>
      <?php else: ?><div class="hero-actions"><a class="button button-light" href="dashboard.php">Buka panel panitia</a></div><?php endif; ?>
    </div>
    <div class="hero-visual"><div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="hero-ticket"><small>EVENT ACCESS</small><strong>YOUR<br>SPACE.</strong><span>REGISTER · PARTICIPATE</span></div><span class="visual-star">✳</span></div>
  </section>
  <section class="events-section" id="daftar-acara">
    <?php if ($flash): ?><div class="notice <?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
    <div class="section-title"><div><span class="eyebrow">JADWAL TERSEDIA</span><h2>Acara mendatang</h2><p>Pilih acara yang ingin kamu ikuti.</p></div><span class="event-total"><?= count($events) ?> acara</span></div>
    <div class="event-grid">
      <?php foreach ($events as $event): $remaining = max(0, (int)$event['kuota'] - (int)$event['jumlah_peserta']); $full = $remaining < 1; $registered = $event['status_akun'] === 'terdaftar'; ?>
        <article class="public-event-card">
          <div class="card-meta"><span>ACARA #<?= str_pad((string)$event['id_acara'], 3, '0', STR_PAD_LEFT) ?></span><span class="<?= $registered || !$full ? 'status-open' : 'status-full' ?>"><?= $registered ? 'Sudah terdaftar' : ($full ? 'Kuota penuh' : 'Pendaftaran tersedia') ?></span></div>
          <h3><?= e($event['nama_acara']) ?></h3>
          <div class="event-detail"><span>▦ <?= e(date('d M Y', strtotime($event['tanggal']))) ?></span><span>⌖ <?= e($event['lokasi']) ?></span></div>
          <div class="quota-row"><span>Peserta terdaftar</span><strong><?= (int)$event['jumlah_peserta'] ?> / <?= (int)$event['kuota'] ?></strong></div>
          <div class="quota-track"><span style="width:<?= min(100, (int)round(((int)$event['jumlah_peserta'] / max(1, (int)$event['kuota'])) * 100)) ?>%"></span></div>
          <div class="card-bottom"><small><?= $remaining ?> slot tersedia</small>
            <?php if ($registered): ?><a class="button button-muted" href="riwayat.php">Lihat pendaftaran</a>
            <?php elseif ($full): ?><button class="button button-disabled" disabled>Penuh</button>
            <?php elseif ($user && $user['role'] === 'peserta'): ?><form action="daftar-proses.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_acara" value="<?= (int)$event['id_acara'] ?>"><button class="button button-green"><?= $event['status_akun'] === 'batal' ? 'Daftar lagi →' : 'Daftar acara →' ?></button></form>
            <?php elseif (!$user): ?><a class="button button-green" href="login.php">Login untuk daftar →</a>
            <?php else: ?><a class="button button-green" href="dashboard.php">Panel panitia</a><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
      <?php if (!$events): ?><div class="empty-state">Belum ada acara yang dibuat panitia.</div><?php endif; ?>
    </div>
  </section>
</main>
<footer class="public-footer">Portal Pendaftaran Acara <span>Informasi acara dan pendaftaran peserta</span></footer>
<script src="assets/js/public.js"></script>
</body></html>
