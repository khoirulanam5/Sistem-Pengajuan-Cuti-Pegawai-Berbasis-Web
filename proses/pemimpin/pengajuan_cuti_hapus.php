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
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'ID pengajuan tidak valid.'];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

// Ambil foto bukti sebelum dihapus
$stmtGet = mysqli_prepare($con,
    "SELECT foto_bukti FROM tb_pengajuan_cuti WHERE id_pengajuan_cuti = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtGet, 'i', $id);
mysqli_stmt_execute($stmtGet);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtGet));

$stmt = mysqli_prepare($con,
    "DELETE FROM tb_pengajuan_cuti WHERE id_pengajuan_cuti = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    if (!empty($row['foto_bukti'])) {
        $filePath = __DIR__ . '/../../assets/img/foto_bukti/' . $row['foto_bukti'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    $_SESSION['toast'] = ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Pengajuan cuti berhasil dihapus.'];
} else {
    $_SESSION['toast'] = ['type' => 'error', 'title' => 'Gagal!', 'text' => 'Pengajuan cuti gagal dihapus.'];
}

header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
exit;