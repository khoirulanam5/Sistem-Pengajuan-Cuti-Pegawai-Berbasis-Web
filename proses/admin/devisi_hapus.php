<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_devisi = (int) ($_POST['id'] ?? 0);

if ($id_devisi === 0) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'ID divisi tidak valid.'];
    header('Location: ' . base_url('index.php?menu=devisi'));
    exit;
}

$stmt = mysqli_prepare($con, "DELETE FROM tb_devisi WHERE id_devisi = ?");
mysqli_stmt_bind_param($stmt, 'i', $id_devisi);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data divisi berhasil dihapus.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Data divisi gagal dihapus.'];

header('Location: ' . base_url('index.php?menu=devisi'));
exit;