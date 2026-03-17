<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$nm_pengguna  = trim($_POST['nm_pengguna'] ?? '');
$username     = trim($_POST['username']    ?? '');
$level        = trim($_POST['level']       ?? '');
$password     = trim($_POST['password']    ?? '');
$allowedLevel = ['admin', 'pemimpin', 'karyawan'];

if (empty($nm_pengguna) || empty($username) || empty($password)
    || !in_array($level, $allowedLevel, true)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap atau level tidak valid.'];
    header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
    exit;
}

// Cek duplikat username
$stmtCek = mysqli_prepare($con, "SELECT id_user FROM tb_user WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmtCek, 's', $username);
mysqli_stmt_execute($stmtCek);
mysqli_stmt_store_result($stmtCek);

if (mysqli_stmt_num_rows($stmtCek) > 0) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Username sudah digunakan.'];
    header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = mysqli_prepare($con,
    "INSERT INTO tb_user (username, password, nm_pengguna, level) VALUES (?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $nm_pengguna, $level);

$_SESSION['toast'] = mysqli_stmt_execute($stmt)
    ? ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Pengguna sistem berhasil ditambahkan.']
    : ['type' => 'error',   'title' => 'Gagal!',    'text' => 'Pengguna sistem gagal ditambahkan.'];

header('Location: ' . base_url('index.php?menu=pengguna_sistem'));
exit;