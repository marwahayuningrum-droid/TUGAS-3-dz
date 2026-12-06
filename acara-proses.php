<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();
$id=(int)($_POST['id_acara']??0);
$nama=trim($_POST['nama_acara']??'');
$tanggal=$_POST['tanggal']??'';
$lokasi=trim($_POST['lokasi']??'');
$kuota=(int)($_POST['kuota']??0);
$errors=[];
$date=DateTime::createFromFormat('Y-m-d',$tanggal);
if($nama===''||mb_strlen($nama)>200)$errors[]='Nama acara wajib diisi (maksimal 200 karakter).';
if(!$date||$date->format('Y-m-d')!==$tanggal)$errors[]='Tanggal acara tidak valid.';
if($lokasi===''||mb_strlen($lokasi)>200)$errors[]='Lokasi wajib diisi (maksimal 200 karakter).';
if($kuota<1)$errors[]='Kuota minimal 1 peserta.';
if($id>0){$check=$pdo->prepare("SELECT id_acara FROM acara WHERE id_acara=?");$check->execute([$id]);if(!$check->fetch())$errors[]='Acara tidak ditemukan.';}
if(!$errors&&$id>0){$active=$pdo->prepare("SELECT COUNT(*) FROM peserta WHERE id_acara=? AND status='terdaftar'");$active->execute([$id]);if($kuota<(int)$active->fetchColumn())$errors[]='Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah terdaftar.';}
if($errors){set_flash(implode(' ',$errors),'error');redirect($id>0?'acara-form.php?id='.$id:'acara-form.php');}
if($id>0){$stmt=$pdo->prepare("UPDATE acara SET nama_acara=?,tanggal=?,lokasi=?,kuota=? WHERE id_acara=?");$stmt->execute([$nama,$tanggal,$lokasi,$kuota,$id]);set_flash('Data acara berhasil diperbarui.');}
else{$stmt=$pdo->prepare("INSERT INTO acara(nama_acara,tanggal,lokasi,kuota) VALUES(?,?,?,?)");$stmt->execute([$nama,$tanggal,$lokasi,$kuota]);set_flash('Acara berhasil ditambahkan.');}
redirect('dashboard.php');
