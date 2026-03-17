<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=profil'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_user     = (int) ($_POST['id_user'] ?? 0);
$nm_pengguna = trim($_POST['nm_pengguna'] ?? '');
$username    = trim($_POST['username'] ?? '');
$password    = $_POST['password'] ?? '';

// Validasi dasar
if ($id_user === 0 || $nm_pengguna === '' || $username === '') {
    $_SESSION['toast'] = [
        'type'  => 'warning',
        'title' => 'Peringatan!',
        'text'  => 'Data tidak lengkap.',
    ];
    header('Location: ' . base_url('index.php?menu=profil'));
    exit;
}

// Jika password diisi → update password
if ($password !== '') {

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($con,
        "UPDATE tb_user 
         SET username = ?, password = ?, nm_pengguna = ? 
         WHERE id_user = ?"
    );

    mysqli_stmt_bind_param($stmt, 'sssi', $username, $hash, $nm_pengguna, $id_user);

} else {
    // Jika password kosong → tidak update password
    $stmt = mysqli_prepare($con,
        "UPDATE tb_user 
         SET username = ?, nm_pengguna = ? 
         WHERE id_user = ?"
    );

    mysqli_stmt_bind_param($stmt, 'ssi', $username, $nm_pengguna, $id_user);
}

// Eksekusi query
if (mysqli_stmt_execute($stmt)) {

    // Update session
    $_SESSION['user']['username']    = $username;
    $_SESSION['user']['nm_pengguna'] = $nm_pengguna;

    $_SESSION['toast'] = [
        'type'  => 'success',
        'title' => 'Berhasil!',
        'text'  => 'Data profil berhasil disimpan.',
    ];

} else {

    $_SESSION['toast'] = [
        'type'  => 'error',
        'title' => 'Gagal!',
        'text'  => 'Data profil gagal disimpan: ' . mysqli_error($con),
    ];
}

header('Location: ' . base_url('index.php?menu=profil'));
exit;