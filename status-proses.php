<?php
require_once 'includes/bootstrap.php';
require_role('peserta');
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('riwayat.php');
verify_csrf();
$id=(int)($_POST['id_peserta']??0);$status=$_POST['status']??'';
if($status!=='batal'){set_flash('Status yang diminta tidak valid.','error');redirect('riwayat.php');}
$stmt=$pdo->prepare("UPDATE peserta SET status='batal' WHERE id_peserta=? AND id_user=? AND status='terdaftar'");
$stmt->execute([$id,current_user()['id_user']]);
set_flash($stmt->rowCount()?'Pendaftaran berhasil dibatalkan.':'Data pendaftaran tidak ditemukan atau sudah dibatalkan.');
redirect('riwayat.php');
