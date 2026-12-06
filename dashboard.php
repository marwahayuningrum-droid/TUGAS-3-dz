<?php
require_once 'includes/bootstrap.php';
require_role('panitia');

/* Query inti dari spesifikasi PDF: LEFT JOIN + COUNT + GROUP BY. */
$sql = "SELECT a.id_acara, a.nama_acara, a.tanggal, a.lokasi, a.kuota,
               COUNT(p.id_peserta) AS jumlah_peserta,
               SUM(CASE WHEN p.status = 'terdaftar' THEN 1 ELSE 0 END) AS peserta_aktif
        FROM acara a
        LEFT JOIN peserta p ON p.id_acara = a.id_acara
        GROUP BY a.id_acara, a.nama_acara, a.tanggal, a.lokasi, a.kuota
        ORDER BY a.tanggal ASC";
$events = $pdo->query($sql)->fetchAll();
$participants = (int)$pdo->query("SELECT COUNT(*) FROM peserta")->fetchColumn();
$registered = (int)$pdo->query("SELECT COUNT(*) FROM peserta WHERE status = 'terdaftar'")->fetchColumn();
$cancelled = (int)$pdo->query("SELECT COUNT(*) FROM peserta WHERE status = 'batal'")->fetchColumn();
$flash = get_flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard Panitia</title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/dashboard.css"></head>
<body class="admin-page"><div class="admin-layout"><?php require 'includes/admin-nav.php'; ?><main class="admin-main">
<header class="admin-topbar"><div><span class="breadcrumb">Panel panitia /</span> Ringkasan acara</div><div class="welcome-user">Halo, <?= e(current_user()['nama']) ?></div></header>
<?php if ($flash): ?><div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<section class="dashboard-hero"><div><span class="eyebrow">PANEL PENGELOLAAN ACARA</span><h1>Kelola acara dan<br><em>pendaftaran peserta.</em></h1><p>Buat acara, pantau jumlah peserta, dan kelola status pendaftaran.</p><a class="button button-light" href="acara-form.php">＋ Tambah acara</a></div><div class="hero-mark">EVENT<br><strong>MANAGER</strong></div></section>
<section class="metric-grid"><article><span class="metric-icon mint">▦</span><small>Total acara</small><strong><?= count($events) ?></strong></article><article><span class="metric-icon blue">♙</span><small>Total peserta</small><strong><?= $participants ?></strong></article><article><span class="metric-icon green">✓</span><small>Terdaftar</small><strong><?= $registered ?></strong></article><article><span class="metric-icon amber">↺</span><small>Batal</small><strong><?= $cancelled ?></strong></article></section>
<section class="admin-section"><div class="section-heading"><div><h2>Daftar acara</h2><p>Jumlah peserta dihitung dari relasi acara dan peserta.</p></div><a class="button button-green" href="acara-form.php">＋ Tambah acara</a></div>
<div class="admin-event-grid"><?php foreach ($events as $event): $active=(int)$event['peserta_aktif'];$remaining=max(0,(int)$event['kuota']-$active);$percent=min(100,(int)round($active/max(1,(int)$event['kuota'])*100));?>
<article class="admin-event-card"><div class="event-card-top"><span class="event-id">ACARA #<?= str_pad((string)$event['id_acara'],3,'0',STR_PAD_LEFT) ?></span><div class="event-tools"><a href="acara-form.php?id=<?= (int)$event['id_acara'] ?>" title="Edit acara">Edit</a><form action="hapus.php" method="post" data-confirm="Hapus acara ini? Acara hanya bisa dihapus jika belum memiliki peserta."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="jenis" value="acara"><input type="hidden" name="id" value="<?= (int)$event['id_acara'] ?>"><button type="submit">Hapus</button></form></div></div>
<h3><?= e($event['nama_acara']) ?></h3><p class="event-info">▦ <?= e(date('d M Y',strtotime($event['tanggal']))) ?> <span>⌖ <?= e($event['lokasi']) ?></span></p>
<div class="event-count-row"><span>Kuota terpakai</span><b><?= $active ?> / <?= (int)$event['kuota'] ?></b></div><div class="progress-track"><span style="width:<?= $percent ?>%"></span></div>
<div class="event-card-footer"><span><?= (int)$event['jumlah_peserta'] ?> data peserta · <?= $remaining ?> slot tersisa</span><a href="peserta.php?id_acara=<?= (int)$event['id_acara'] ?>">Kelola peserta →</a></div></article><?php endforeach; ?>
<?php if (!$events): ?><div class="empty-state">Belum ada acara. Klik “Tambah acara” untuk membuat acara pertama.</div><?php endif; ?></div></section>
<footer class="admin-footer">Portal Pendaftaran Acara <span>Panel Panitia</span></footer></main></div><script src="assets/js/dashboard.js"></script></body></html>
