<?php
require_once 'includes/bootstrap.php';
require_role('panitia');
if($_SERVER['REQUEST_METHOD']!=='POST')redirect('dashboard.php');
verify_csrf();
$jenis=$_POST['jenis']??'';$id=(int)($_POST['id']??0);
if($id<1){set_flash('Data tidak valid.','error');redirect('dashboard.php');}
if($jenis==='peserta'){
    $stmt=$pdo->prepare("SELECT id_acara FROM peserta WHERE id_peserta=?");$stmt->execute([$id]);$row=$stmt->fetch();
    if(!$row){set_flash('Peserta tidak ditemukan.','error');redirect('dashboard.php');}
    $delete=$pdo->prepare("DELETE FROM peserta WHERE id_peserta=?");$delete->execute([$id]);
    set_flash('Data peserta berhasil dihapus.');
    redirect('peserta.php?id_acara='.(int)$row['id_acara']);
}
if($jenis==='acara'){
    $count=$pdo->prepare("SELECT COUNT(*) FROM peserta WHERE id_acara=?");$count->execute([$id]);
    if((int)$count->fetchColumn()>0){set_flash('Acara tidak bisa dihapus karena masih memiliki peserta. Hapus data pesertanya terlebih dahulu.','error');redirect('dashboard.php');}
    $delete=$pdo->prepare("DELETE FROM acara WHERE id_acara=?");$delete->execute([$id]);
    set_flash($delete->rowCount()?'Acara berhasil dihapus.':'Acara tidak ditemukan.',$delete->rowCount()?'success':'error');
    redirect('dashboard.php');
}
set_flash('Jenis data tidak dikenali.','error');
redirect('dashboard.php');
