<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

if (empty($_SESSION['user']['id_user']) || $_SESSION['user']['level'] !== 'admin') {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_pengajuan_cuti = (int)  ($_POST['id_pengajuan_cuti'] ?? 0);
$validasi_cuti     = trim($_POST['validasi_cuti']         ?? '');
$keputusan         = trim($_POST['keputusan_validasi']    ?? '');
$allowedKeputusan  = ['Diterima', 'Ditolak'];

if ($id_pengajuan_cuti === 0 || !in_array($keputusan, $allowedKeputusan, true)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap atau keputusan tidak valid.'];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

// Jika admin terima → status jadi Proses (menunggu validasi pemimpin)
// Jika admin tolak  → status jadi Ditolak langsung
$status_pengajuan = $keputusan === 'Diterima' ? 'Proses' : 'Ditolak';

$stmt = mysqli_prepare($con,
    "UPDATE tb_pengajuan_cuti
     SET validasi_admin   = ?,
         status_pengajuan = ?
     WHERE id_pengajuan_cuti = ?"
);
mysqli_stmt_bind_param($stmt, 'ssi', $validasi_cuti, $status_pengajuan, $id_pengajuan_cuti);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Validasi pengajuan cuti berhasil disimpan.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Validasi pengajuan cuti gagal disimpan.'];

header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
exit;