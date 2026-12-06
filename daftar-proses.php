<?php
require_once 'includes/bootstrap.php';
require_role('peserta');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

verify_csrf();
$eventId = (int) ($_POST['id_acara'] ?? 0);
$user = current_user();

$pdo->beginTransaction();

$eventStmt = $pdo->prepare('SELECT id_acara, nama_acara, kuota FROM acara WHERE id_acara = ? FOR UPDATE');
$eventStmt->execute([$eventId]);
$event = $eventStmt->fetch();

if (!$event) {
    $pdo->rollBack();
    set_flash('Acara tidak ditemukan.', 'error');
    redirect('index.php#daftar-acara');
}

$registrationStmt = $pdo->prepare(
    'SELECT id_peserta, status FROM peserta WHERE id_user = ? AND id_acara = ? LIMIT 1'
);
$registrationStmt->execute([$user['id_user'], $eventId]);
$registration = $registrationStmt->fetch();

if ($registration && $registration['status'] === 'terdaftar') {
    $pdo->rollBack();
    set_flash('Akun ini sudah terdaftar pada acara tersebut.', 'error');
    redirect('index.php#daftar-acara');
}

$duplicateStmt = $pdo->prepare(
    'SELECT id_peserta FROM peserta WHERE id_acara = ? AND email = ? AND id_peserta <> ? LIMIT 1'
);
$duplicateStmt->execute([
    $eventId,
    $user['email'],
    $registration ? $registration['id_peserta'] : 0,
]);

if ($duplicateStmt->fetch()) {
    $pdo->rollBack();
    set_flash('Email akun ini sudah terdaftar pada acara tersebut.', 'error');
    redirect('index.php#daftar-acara');
}

$countStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM peserta WHERE id_acara = ? AND status = 'terdaftar'"
);
$countStmt->execute([$eventId]);

if ((int) $countStmt->fetchColumn() >= (int) $event['kuota']) {
    $pdo->rollBack();
    set_flash('Tidak bisa bergabung: kuota acara sudah penuh.', 'error');
    redirect('index.php#daftar-acara');
}

if ($registration) {
    $updateStmt = $pdo->prepare(
        "UPDATE peserta
         SET nama = ?, email = ?, status = 'terdaftar', tanggal_daftar = CURRENT_TIMESTAMP
         WHERE id_peserta = ? AND id_user = ?"
    );
    $updateStmt->execute([
        $user['nama'],
        $user['email'],
        $registration['id_peserta'],
        $user['id_user'],
    ]);
} else {
    $insertStmt = $pdo->prepare(
        "INSERT INTO peserta (id_user, id_acara, nama, email, status)
         VALUES (?, ?, ?, ?, 'terdaftar')"
    );
    $insertStmt->execute([
        $user['id_user'],
        $eventId,
        $user['nama'],
        $user['email'],
    ]);
}

$pdo->commit();
set_flash('Pendaftaran berhasil. Cek status acara di halaman pendaftaran saya.');
redirect('riwayat.php');
