<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/functions/lib_function.php';
require_once __DIR__ . '/functions/menu_function.php';

$user  = $_SESSION['user'] ?? null;
$level = $user['level']    ?? null;

$menuMap = [
    'pemimpin' => 'menu/pemimpin/index.php',
    'admin'    => 'menu/admin/index.php',
    'karyawan' => 'menu/karyawan/index.php',
];

$includePath  = $menuMap[$level] ?? 'menu/login.php';
$allowedPaths = array_merge(array_values($menuMap), ['menu/login.php']);

if (!in_array($includePath, $allowedPaths, strict: true)) {
    $includePath = 'menu/login.php';
}

include $includePath;