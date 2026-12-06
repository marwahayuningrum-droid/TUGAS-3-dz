<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('dashboard.php');
verify_csrf();
$id=(int)($_POST['id_peserta']??0);
$nama=trim($_POST['nama']??'');$email=strtolower(trim($_POST['email']??''));$eventId=(int)($_POST['id_acara']??0);$status=$_POST['status']??'terdaftar';
$back=$id>0?'peserta-form.php?id='.$id:'peserta-form.php?id_acara='.$eventId;
$errors=[];
if($nama===''||mb_strlen($nama)>100)$errors[]='Nama peserta wajib diisi (maksimal 100 karakter).';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>150)$errors[]='Email peserta tidak valid.';
if(!in_array($status,['terdaftar','batal'],true))$errors[]='Status peserta tidak valid.';
$eventStmt=$pdo->prepare("SELECT id_acara,kuota FROM acara WHERE id_acara=?");$eventStmt->execute([$eventId]);$event=$eventStmt->fetch();if(!$event)$errors[]='Acara tidak ditemukan.';
$current=null;if($id>0){$s=$pdo->prepare("SELECT * FROM peserta WHERE id_peserta=?");$s->execute([$id]);$current=$s->fetch();if(!$current)$errors[]='Peserta tidak ditemukan.';}
if(!$errors){$dup=$pdo->prepare("SELECT COUNT(*) FROM peserta WHERE id_acara=? AND email=? AND id_peserta<>?");$dup->execute([$eventId,$email,$id]);if((int)$dup->fetchColumn()>0)$errors[]='Email tersebut sudah terdaftar pada acara yang sama.';}
if(!$errors&&$status==='terdaftar'){$count=$pdo->prepare("SELECT COUNT(*) FROM peserta WHERE id_acara=? AND status='terdaftar' AND id_peserta<>?");$count->execute([$eventId,$id]);if((int)$count->fetchColumn()>=(int)$event['kuota'])$errors[]='Pendaftaran ditolak karena kuota acara sudah penuh.';}
if($errors){set_flash(implode(' ',$errors),'error');redirect($back);}
if($id>0){$stmt=$pdo->prepare("UPDATE peserta SET id_acara=?,nama=?,email=?,status=? WHERE id_peserta=?");$stmt->execute([$eventId,$nama,$email,$status,$id]);}
else{$stmt=$pdo->prepare("INSERT INTO peserta(id_acara,nama,email,status) VALUES(?,?,?,?)");$stmt->execute([$eventId,$nama,$email,$status]);}
set_flash($id>0?'Data peserta berhasil diperbarui.':'Peserta berhasil ditambahkan.');
redirect('peserta.php?id_acara='.$eventId);
