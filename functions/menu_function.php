<?php
// ============================================
// PAGE ROUTER HELPER
// ============================================
const HALAMAN_PEMIMPIN = [
    'utama'                 => 'utama.php',
    'pengguna_sistem'       => 'pengguna.php',
    'devisi'                => 'devisi.php',
    'jenis_cuti'            => 'jenis_cuti.php',
    'karyawan'              => 'karyawan.php',
    'pengajuan_cuti'        => 'pengajuan_cuti.php',
    'laporan_cuti_karyawan' => 'laporan_cuti_karyawan.php',
    'laporan'               => 'laporan.php',
    'profil'                => 'profil.php',
];

const HALAMAN_ADMIN = [
    'utama'          => 'utama.php',
    'devisi'         => 'devisi.php',
    'jenis_cuti'     => 'jenis_cuti.php',
    'karyawan'       => 'karyawan.php',
    'pengajuan_cuti' => 'pengajuan_cuti.php',
    'profil'         => 'profil.php',
];

const HALAMAN_KARYAWAN = [
    'utama'          => 'utama.php',
    'data_diri'      => 'data_diri.php',
    'pengajuan_cuti' => 'pengajuan_cuti.php',
    'profil'         => 'profil.php',
];

// ============================================
// CORE ROUTER
// ============================================
function tampil_halaman(string $role, array $daftar, string $menu): void
{
    global $con; // ← fix: $con tersedia di dalam function scope

    $file = $daftar[$menu] ?? 'utama.php';
    include "menu/{$role}/{$file}";
}

function tampil_halaman_pemimpin(string $menu = 'utama'): void
{
    tampil_halaman('pemimpin', HALAMAN_PEMIMPIN, $menu);
}

function tampil_halaman_admin(string $menu = 'utama'): void
{
    tampil_halaman('admin', HALAMAN_ADMIN, $menu);
}

function tampil_halaman_karyawan(string $menu = 'utama'): void
{
    tampil_halaman('karyawan', HALAMAN_KARYAWAN, $menu);
}