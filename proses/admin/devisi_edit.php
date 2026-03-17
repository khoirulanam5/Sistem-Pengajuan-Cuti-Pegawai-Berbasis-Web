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

$id_devisi = (int)  ($_POST['id_devisi'] ?? 0);
$nm_devisi = trim($_POST['nm_devisi']    ?? '');

if ($id_devisi === 0 || empty($nm_devisi)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap.'];
    header('Location: ' . base_url('index.php?menu=devisi'));
    exit;
}

$stmt = mysqli_prepare($con, "UPDATE tb_devisi SET nm_devisi = ? WHERE id_devisi = ?");
mysqli_stmt_bind_param($stmt, 'si', $nm_devisi, $id_devisi);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data divisi berhasil diperbarui.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Data divisi gagal diperbarui.'];

header('Location: ' . base_url('index.php?menu=devisi'));
exit;