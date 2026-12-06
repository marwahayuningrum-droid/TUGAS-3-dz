<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
$id=(int)($_GET['id_acara']??0);
$eventStmt=$pdo->prepare("SELECT * FROM acara WHERE id_acara=?");$eventStmt->execute([$id]);$event=$eventStmt->fetch();
if(!$event){set_flash('Acara tidak ditemukan.','error');redirect('dashboard.php');}
$stmt=$pdo->prepare("SELECT p.*,u.email AS email_akun FROM peserta p LEFT JOIN users u ON u.id_user=p.id_user WHERE p.id_acara=? ORDER BY p.id_peserta DESC");$stmt->execute([$id]);$participants=$stmt->fetchAll();
$flash=get_flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Peserta <?= e($event['nama_acara']) ?></title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/participants.css"></head><body class="admin-page">
<div class="participants-wrap"><header class="participants-header"><a class="back-link" href="dashboard.php">← Dashboard</a><div class="profile-chip"><?= e(current_user()['nama']) ?> · Panitia</div></header>
<?php if($flash):?><div class="notice <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif;?>
<section class="participants-hero"><span class="eyebrow">DAFTAR PESERTA PER ACARA</span><h1><?=e($event['nama_acara'])?></h1><div class="event-meta"><span>▦ <?=e(date('d M Y',strtotime($event['tanggal'])))?></span><span>⌖ <?=e($event['lokasi'])?></span><span>Kuota <?= (int)$event['kuota'] ?></span></div></section>
<section class="participants-panel"><div class="section-heading"><div><h2>Data peserta</h2><p><?=count($participants)?> peserta tercatat pada acara ini.</p></div><a class="button button-green" href="peserta-form.php?id_acara=<?=$id?>">＋ Tambah peserta</a></div>
<div class="participant-filter"><input type="search" id="participantSearch" placeholder="Cari nama atau email peserta..."></div>
<div class="table-scroll"><table id="participantTable"><thead><tr><th>Peserta</th><th>Email</th><th>Status</th><th>Tanggal daftar</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($participants as $p):?><tr><td><div class="person-cell"><span class="person-avatar"><?=e(strtoupper(substr($p['nama'],0,1)))?></span><b><?=e($p['nama'])?></b></div></td><td><?=e($p['email'])?></td><td><span class="status-pill <?=e($p['status'])?>"><?=e(ucfirst($p['status']))?></span></td><td><?=e(date('d/m/Y H:i',strtotime($p['tanggal_daftar'])))?></td><td><div class="row-actions"><a href="peserta-form.php?id=<?=(int)$p['id_peserta']?>">Edit</a><form action="hapus.php" method="post" data-confirm="Hapus data peserta ini?"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="jenis" value="peserta"><input type="hidden" name="id" value="<?=(int)$p['id_peserta']?>"><button>Hapus</button></form></div></td></tr><?php endforeach;?>
<?php if(!$participants):?><tr><td colspan="5" class="empty-state">Belum ada peserta untuk acara ini.</td></tr><?php endif;?></tbody></table></div></section></div><script src="assets/js/participants.js"></script></body></html>
