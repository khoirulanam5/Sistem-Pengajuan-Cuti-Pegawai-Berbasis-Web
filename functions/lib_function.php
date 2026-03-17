<?php
// ============================================
// FUNCTIONS HELPER
// ============================================
require_once __DIR__ . '/../config/config.php';

// ============================================
// DATE HELPER
// ============================================
const BULAN_PENDEK  = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
const BULAN_PANJANG = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HARI_PENDEK   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

function parse_tanggal(string $tgl): ?array
{
    $ts = strtotime($tgl);
    if ($ts === false) return null;

    $d = getdate($ts);
    return [
        'tgl'  => str_pad((string) $d['mday'], 2, '0', STR_PAD_LEFT),
        'bln'  => $d['mon'],
        'thn'  => $d['year'],
        'wday' => $d['wday'],
    ];
}

function format_tanggal(string $tgl): string
{
    $d = parse_tanggal($tgl);
    if ($d === null) return '-';

    return HARI_PENDEK[$d['wday']] . ', ' . $d['tgl'] . '-' . BULAN_PENDEK[$d['bln']] . '-' . $d['thn'];
}

function format_tanggal_lahir(string $tempat, string $tgl): string
{
    $d = parse_tanggal($tgl);
    if ($d === null) return '-';

    return $tempat . ', ' . $d['tgl'] . '-' . BULAN_PENDEK[$d['bln']] . '-' . $d['thn'];
}

function format_tanggal_laporan(string $tempat, string $tgl): string
{
    $d = parse_tanggal($tgl);
    if ($d === null) return '-';

    return $tempat . ', ' . $d['tgl'] . ' ' . BULAN_PANJANG[$d['bln']] . ' ' . $d['thn'];
}

function format_tanggal_strip(string $tgl): string
{
    $d = parse_tanggal($tgl);
    if ($d === null) return '-';

    return $d['tgl'] . '-' . str_pad((string) $d['bln'], 2, '0', STR_PAD_LEFT) . '-' . $d['thn'];
}

function indonesia_tgl(string $tgl): string
{
    return format_tanggal_strip($tgl);
}

// ============================================
// CURRENCY HELPER
// ============================================
function format_rupiah(int|float $rp): string
{
    return 'Rp' . number_format($rp, 0, ',', '.');
}

function format_rupiah_akunting(int|float $rp): string
{
    $angka = number_format($rp, 0, ',', '.');
    return '<div class="float-left">Rp</div>'
         . '<div class="float-right">' . $angka . '</div>'
         . '<div class="clear-both"></div>';
}

function format_rupiah_kwitansi(int|float $rp): string
{
    return 'Rp' . number_format($rp, 0, ',', '.') . ',-';
}

// ============================================
// NUMBER HELPER
// ============================================
function format_nomor(string $prefix, string|int $no): string
{
    return $prefix . '-' . str_pad((string) $no, 6, '0', STR_PAD_LEFT);
}

// ============================================
// AUTO CODE GENERATOR
// ============================================
function kode_otomatis(string $tabel, string $id, string $inisial): string
{
    global $con;

    $hasil = mysqli_query($con, "SELECT MAX($id) AS maxKode FROM $tabel");
    $data  = mysqli_fetch_array($hasil);

    $angka = $data['maxKode'] !== null ? (int) substr($data['maxKode'], strlen($inisial)) : 0;
    $angka++;

    return $inisial . str_pad((string) $angka, 5 - strlen($inisial), '0', STR_PAD_LEFT);
}

// ============================================
// QUERY FUNCTIONS
// ============================================
function list_pengguna_sistem(): mixed
{
    global $con;
    return mysqli_query($con, "SELECT * FROM tb_user");
}

function list_devisi(): mixed
{
    global $con;
    return mysqli_query($con, "SELECT * FROM tb_devisi ORDER BY id_devisi DESC");
}

function list_jenis_cuti(): mixed
{
    global $con;
    return mysqli_query($con, "SELECT * FROM tb_jenis_cuti ORDER BY id_jenis_cuti DESC");
}

function list_karyawan(): mixed
{
    global $con;
    return mysqli_query($con,
        "SELECT * FROM tb_karyawan a
         JOIN tb_devisi b ON a.id_devisi = b.id_devisi
         ORDER BY a.id_karyawan DESC"
    );
}

function list_pengajuan_cuti_by_karyawan(int $id): mixed
{
    global $con;
    $id = mysqli_real_escape_string($con, (string) $id);
    return mysqli_query($con,
        "SELECT * FROM tb_pengajuan_cuti a
         JOIN tb_karyawan b   ON a.id_karyawan  = b.id_karyawan
         JOIN tb_jenis_cuti c ON a.id_jenis_cuti = c.id_jenis_cuti
         WHERE b.id_user = '$id'
         ORDER BY a.id_pengajuan_cuti DESC"
    );
}

function list_pengajuan_cuti(): mixed
{
    global $con;
    return mysqli_query($con,
        "SELECT * FROM tb_pengajuan_cuti a
         JOIN tb_karyawan b   ON a.id_karyawan  = b.id_karyawan
         JOIN tb_jenis_cuti c ON a.id_jenis_cuti = c.id_jenis_cuti
         ORDER BY a.id_pengajuan_cuti DESC"
    );
}