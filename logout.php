<?php
require_once 'includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$_SESSION = [];
session_regenerate_id(true);
set_flash('Kamu berhasil logout.');
redirect('index.php');
