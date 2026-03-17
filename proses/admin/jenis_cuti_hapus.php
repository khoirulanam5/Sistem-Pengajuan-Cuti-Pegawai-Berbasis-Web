<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_jenis_cuti = (int) ($_POST['id'] ?? 0);

if ($id_jenis_cuti === 0) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'ID jenis cuti tidak valid.'];
    header('Location: ' . base_url('index.php?menu=jenis_cuti'));
    exit;
}

$stmt = mysqli_prepare($con, "DELETE FROM tb_jenis_cuti WHERE id_jenis_cuti = ?");
mysqli_stmt_bind_param($stmt, 'i', $id_jenis_cuti);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data jenis cuti berhasil dihapus.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Data jenis cuti gagal dihapus.'];

header('Location: ' . base_url('index.php?menu=jenis_cuti'));
exit;