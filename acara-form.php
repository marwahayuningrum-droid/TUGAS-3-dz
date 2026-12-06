<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
$id = (int)($_GET['id'] ?? 0);
$event = ['nama_acara'=>'','tanggal'=>'','lokasi'=>'','kuota'=>10];
if ($id > 0) {
    $stmt=$pdo->prepare("SELECT * FROM acara WHERE id_acara=?"); $stmt->execute([$id]); $event=$stmt->fetch();
    if (!$event) { set_flash('Acara tidak ditemukan.','error'); redirect('dashboard.php'); }
}
$flash=get_flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $id ? 'Edit Acara' : 'Tambah Acara' ?></title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/form.css"></head><body class="admin-form-page">
<main class="form-page-wrap"><a class="back-link" href="dashboard.php">← Kembali ke dashboard</a><section class="form-card"><span class="eyebrow">DATA ACARA</span><h1><?= $id ? 'Edit acara' : 'Tambah acara' ?></h1><p>Lengkapi informasi acara, lokasi, tanggal, dan kuota peserta.</p>
<?php if ($flash): ?><div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
<form action="acara-proses.php" method="post" class="data-form" id="eventForm"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_acara" value="<?= $id ?>">
<label>Nama acara<input type="text" name="nama_acara" maxlength="200" required value="<?= e($event['nama_acara']) ?>" placeholder="Contoh: Seminar Teknologi"></label>
<div class="form-row"><label>Tanggal acara<input type="date" name="tanggal" required value="<?= e($event['tanggal']) ?>"></label><label>Kuota peserta<input type="number" name="kuota" min="1" required value="<?= e($event['kuota']) ?>"></label></div>
<label>Lokasi acara<input type="text" name="lokasi" maxlength="200" required value="<?= e($event['lokasi']) ?>" placeholder="Contoh: Aula sekolah"></label>
<div class="form-actions"><a class="button button-muted" href="dashboard.php">Batal</a><button class="button button-green" type="submit"><?= $id ? 'Simpan perubahan' : 'Buat acara' ?></button></div></form></section></main><script src="assets/js/form.js"></script></body></html>
