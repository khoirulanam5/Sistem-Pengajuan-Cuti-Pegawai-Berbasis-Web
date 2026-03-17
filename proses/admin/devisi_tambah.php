<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=devisi'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$nm_devisi = trim($_POST['nm_devisi'] ?? '');

if (empty($nm_devisi)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Nama divisi tidak boleh kosong.'];
    header('Location: ' . base_url('index.php?menu=devisi'));
    exit;
}

$stmt = mysqli_prepare($con, "INSERT INTO tb_devisi (nm_devisi) VALUES (?)");
mysqli_stmt_bind_param($stmt, 's', $nm_devisi);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data divisi berhasil ditambahkan.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Data divisi gagal ditambahkan.'];

header('Location: ' . base_url('index.php?menu=devisi'));
exit;