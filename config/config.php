<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

$con = mysqli_connect('localhost', 'root', '', 'db_cuti');

if (!$con || mysqli_connect_errno()) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');

// Matikan strict mode agar kompatibel dengan data lama
mysqli_query($con, "SET SESSION sql_mode = ''");

function base_url(string $path = ''): string {
    return 'http://localhost/cuti/' . ltrim($path, '/');
}