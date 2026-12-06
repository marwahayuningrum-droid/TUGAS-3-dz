<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
$id=(int)($_GET['id']??0);
$eventId=(int)($_GET['id_acara']??0);
$participant=['nama'=>'','email'=>'','id_acara'=>$eventId,'status'=>'terdaftar'];
if($id>0){$stmt=$pdo->prepare("SELECT * FROM peserta WHERE id_peserta=?");$stmt->execute([$id]);$participant=$stmt->fetch();if(!$participant){set_flash('Peserta tidak ditemukan.','error');redirect('dashboard.php');}}
$events=$pdo->query("SELECT id_acara,nama_acara FROM acara ORDER BY tanggal ASC")->fetchAll();
if(!$events){set_flash('Buat acara terlebih dahulu sebelum menambahkan peserta.','error');redirect('dashboard.php');}
$flash=get_flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $id?'Edit Peserta':'Tambah Peserta' ?></title><link rel="stylesheet" href="assets/css/base.css"><link rel="stylesheet" href="assets/css/form.css"></head><body class="admin-form-page"><main class="form-page-wrap"><a class="back-link" href="<?= $id?'peserta.php?id_acara='.(int)$participant['id_acara']:($eventId?'peserta.php?id_acara='.$eventId:'dashboard.php') ?>">← Kembali</a><section class="form-card"><span class="eyebrow">DATA PESERTA</span><h1><?= $id?'Edit peserta':'Tambah peserta' ?></h1><p>Isi data peserta atau ubah status pendaftaran.</p><?php if($flash):?><div class="notice <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif;?>
<form action="peserta-proses.php" method="post" class="data-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id_peserta" value="<?=$id?>">
<label>Nama peserta<input name="nama" maxlength="100" required value="<?=e($participant['nama'])?>"></label>
<label>Email peserta<input type="email" name="email" maxlength="150" required value="<?=e($participant['email'])?>"></label>
<label>Pilih acara<select name="id_acara" required><?php foreach($events as $ev):?><option value="<?=$ev['id_acara']?>" <?=$participant['id_acara']==$ev['id_acara']?'selected':''?>><?=e($ev['nama_acara'])?></option><?php endforeach;?></select></label>
<label>Status pendaftaran<select name="status"><option value="terdaftar" <?=$participant['status']==='terdaftar'?'selected':''?>>Terdaftar</option><option value="batal" <?=$participant['status']==='batal'?'selected':''?>>Batal</option></select></label>
<div class="form-actions"><a class="button button-muted" href="<?= $id?'peserta.php?id_acara='.(int)$participant['id_acara']:($eventId?'peserta.php?id_acara='.$eventId:'dashboard.php') ?>">Batal</a><button class="button button-green">Simpan data</button></div></form></section></main><script src="assets/js/form.js"></script></body></html>
