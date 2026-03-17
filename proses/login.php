<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php'));
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['toast'] = [
        'type'  => 'warning',
        'title' => 'Peringatan!',
        'text'  => 'Username dan Password tidak boleh kosong.',
    ];
    header('Location: ' . base_url('index.php'));
    exit;
}

$stmt = mysqli_prepare($con, "SELECT * FROM tb_user WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    // Gunakan password_verify untuk password yang sudah di-hash
    if (!password_verify($password, $user['password'])) {
        $_SESSION['toast'] = [
            'type'  => 'error',
            'title' => 'Login Gagal!',
            'text'  => 'Username atau Password salah.',
        ];
        header('Location: ' . base_url('index.php'));
        exit;
    }

    $_SESSION['user'] = [
        'id_user'     => $user['id_user'],
        'username'    => $user['username'],
        'nm_pengguna' => $user['nm_pengguna'],
        'level'       => $user['level'],
    ];

    $_SESSION['toast'] = [
        'type'     => 'success',
        'title'    => 'Login Berhasil!',
        'text'     => 'Selamat datang, ' . htmlspecialchars($user['nm_pengguna']) . '!',
        'redirect' => base_url('index.php'),
    ];

    header('Location: ' . base_url('index.php'));
    exit;
}

$_SESSION['toast'] = [
    'type'  => 'error',
    'title' => 'Login Gagal!',
    'text'  => 'Username atau Password salah.',
];
header('Location: ' . base_url('index.php'));
exit;