<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id === 0) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'ID pengguna tidak valid.'];
    header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
    exit;
}

if ($id === (int) $_SESSION['user']['id_user']) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Anda tidak dapat menghapus akun sendiri.'];
    header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
    exit;
}

$stmt = mysqli_prepare($con, "DELETE FROM tb_user WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Pengguna sistem berhasil dihapus.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Pengguna sistem gagal dihapus.'];

header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
exit;