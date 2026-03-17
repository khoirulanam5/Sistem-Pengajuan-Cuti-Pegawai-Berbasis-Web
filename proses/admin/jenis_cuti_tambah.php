<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=jenis_cuti'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$nm_jenis_cuti     = trim($_POST['nm_jenis_cuti']     ?? '');
$durasi_cuti_max   = (int)  ($_POST['durasi_cuti_max']   ?? 0);
$ket_jenis_cuti    = trim($_POST['ket_jenis_cuti']    ?? '');
$status_jenis_cuti = trim($_POST['status_jenis_cuti'] ?? '');
$allowedStatus     = ['Normatif', 'Non Normatif'];

if (empty($nm_jenis_cuti) || $durasi_cuti_max <= 0
    || !in_array($status_jenis_cuti, $allowedStatus, true)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap atau status tidak valid.'];
    header('Location: ' . base_url('index.php?menu=jenis_cuti'));
    exit;
}

$stmt = mysqli_prepare($con,
    "INSERT INTO tb_jenis_cuti (nm_jenis_cuti, durasi_cuti_max, ket_jenis_cuti, status_jenis_cuti)
     VALUES (?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'siss', $nm_jenis_cuti, $durasi_cuti_max, $ket_jenis_cuti, $status_jenis_cuti);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data jenis cuti berhasil ditambahkan.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Data jenis cuti gagal ditambahkan.'];

header('Location: ' . base_url('index.php?menu=jenis_cuti'));
exit;