<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_karyawan = (int) ($_POST['id'] ?? 0);

if ($id_karyawan === 0) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'ID karyawan tidak valid.'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// Ambil id_user dan foto sebelum dihapus
$stmtGet = mysqli_prepare($con,
    "SELECT id_user, foto_karyawan FROM tb_karyawan WHERE id_karyawan = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtGet, 'i', $id_karyawan);
mysqli_stmt_execute($stmtGet);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtGet));

if (!$data) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data karyawan tidak ditemukan.'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

$id_user   = (int) $data['id_user'];
$uploadDir = __DIR__ . '/../../assets/img/foto_karyawan/';

// DELETE karyawan dulu, lalu user
$s1 = mysqli_prepare($con, "DELETE FROM tb_karyawan WHERE id_karyawan = ?");
mysqli_stmt_bind_param($s1, 'i', $id_karyawan);

$s2 = mysqli_prepare($con, "DELETE FROM tb_user WHERE id_user = ?");
mysqli_stmt_bind_param($s2, 'i', $id_user);

if (mysqli_stmt_execute($s1) && mysqli_stmt_execute($s2)) {
    if (!empty($data['foto_karyawan']) && file_exists($uploadDir . $data['foto_karyawan'])) {
        unlink($uploadDir . $data['foto_karyawan']);
    }
    $_SESSION['toast'] = ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data karyawan berhasil dihapus.'];
} else {
    $_SESSION['toast'] = ['type' => 'error', 'title' => 'Gagal!', 'text' => 'Data karyawan gagal dihapus.'];
}

header('Location: ' . base_url('index.php?menu=karyawan'));
exit;