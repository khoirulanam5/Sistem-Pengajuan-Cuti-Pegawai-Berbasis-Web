<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$idKaryawan    = (int)  ($_POST['id_karyawan']   ?? 0);
$idJenisCuti   = (int)  ($_POST['id_jenis_cuti'] ?? 0);
$tglAwal       = trim($_POST['tgl_awal']         ?? '');
$tglAkhir      = trim($_POST['tgl_akhir']        ?? '');
$keperluanCuti = trim($_POST['keperluan']        ?? '');
$tglPengajuan  = trim($_POST['tgl_pengajuan']    ?? date('Y-m-d'));

if ($idKaryawan === 0 || $idJenisCuti === 0 || empty($tglAwal) || empty($tglAkhir)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap.'];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

// Validasi tanggal
try {
    $tgl1 = new DateTime($tglAwal);
    $tgl2 = new DateTime($tglAkhir);
} catch (Exception $e) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Format tanggal tidak valid.'];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

if ($tgl2 < $tgl1) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Tanggal akhir tidak boleh sebelum tanggal awal.'];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

$lamaCuti = (int) $tgl1->diff($tgl2)->days + 1;

// 🔥 AMBIL DATA JENIS CUTI DARI DATABASE (FIX UTAMA)
$stmtJenis = mysqli_prepare($con,
    "SELECT durasi_cuti_max, status_jenis_cuti 
     FROM tb_jenis_cuti 
     WHERE id_jenis_cuti = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtJenis, 'i', $idJenisCuti);
mysqli_stmt_execute($stmtJenis);
$resultJenis = mysqli_stmt_get_result($stmtJenis);
$dataJenis   = mysqli_fetch_assoc($resultJenis);

if (!$dataJenis) {
    $_SESSION['toast'] = [
        'type'  => 'error',
        'title' => 'Gagal!',
        'text'  => 'Jenis cuti tidak ditemukan.',
    ];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

$maxCuti         = (int) $dataJenis['durasi_cuti_max'];
$statusJenisCuti = $dataJenis['status_jenis_cuti'];

// Upload file bukti
$uploadDir  = __DIR__ . '/../../assets/img/foto_bukti/';
$allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'webp'];
$fotoBukti  = '';

if (!empty($_FILES['foto_bukti']['name'])) {
    $ext     = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
    $tmpPath = $_FILES['foto_bukti']['tmp_name'];

    if (!in_array($ext, $allowedExt, true)) {
        $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Format file tidak didukung.'];
        header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
        exit;
    }

    $namaFile = date('YmdHis') . '_' . $idKaryawan . '.' . $ext;

    if (!move_uploaded_file($tmpPath, $uploadDir . $namaFile)) {
        $_SESSION['toast'] = ['type' => 'error', 'title' => 'Gagal!', 'text' => 'Upload file gagal.'];
        header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
        exit;
    }

    $fotoBukti = $namaFile;
}

// Cek pengajuan pending
$stmtPending = mysqli_prepare($con,
    "SELECT id_pengajuan_cuti 
     FROM tb_pengajuan_cuti
     WHERE id_karyawan = ? 
       AND status_pengajuan = 'Pengajuan' 
     LIMIT 1"
);
mysqli_stmt_bind_param($stmtPending, 'i', $idKaryawan);
mysqli_stmt_execute($stmtPending);
mysqli_stmt_store_result($stmtPending);

if (mysqli_stmt_num_rows($stmtPending) > 0) {
    $_SESSION['toast'] = [
        'type'  => 'warning',
        'title' => 'Peringatan!',
        'text'  => 'Masih ada pengajuan yang belum divalidasi.',
    ];
    header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
    exit;
}

// FUNCTION INSERT
$insert = function () use (
    $con, $idKaryawan, $idJenisCuti, $tglPengajuan,
    $tglAwal, $tglAkhir, $lamaCuti, $keperluanCuti, $fotoBukti
) {
    $stmt = mysqli_prepare($con,
        "INSERT INTO tb_pengajuan_cuti
        (id_karyawan, id_jenis_cuti, tgl_pengajuan, tgl_validasi,
         tgl_cuti_awal, tgl_cuti_akhir, lama_cuti, keperluan_cuti,
         validasi_admin, validasi_pemimpin, status_pengajuan, ket_status, foto_bukti)
        VALUES (?, ?, ?, '', ?, ?, ?, ?, '', '', 'Pengajuan', '', ?)"
    );

    mysqli_stmt_bind_param($stmt, 'iisssiis',
        $idKaryawan, $idJenisCuti, $tglPengajuan,
        $tglAwal, $tglAkhir, $lamaCuti, $keperluanCuti, $fotoBukti
    );

    return mysqli_stmt_execute($stmt);
};

// VALIDASI CUTI
if ($statusJenisCuti === 'Normatif') {

    $stmtTotal = mysqli_prepare($con,
        "SELECT COALESCE(SUM(a.lama_cuti),0) AS total
         FROM tb_pengajuan_cuti a
         JOIN tb_jenis_cuti b ON a.id_jenis_cuti = b.id_jenis_cuti
         WHERE a.id_karyawan = ?
           AND a.status_pengajuan = 'Diterima'
           AND b.status_jenis_cuti = 'Normatif'"
    );

    mysqli_stmt_bind_param($stmtTotal, 'i', $idKaryawan);
    mysqli_stmt_execute($stmtTotal);
    $resTotal = mysqli_stmt_get_result($stmtTotal);
    $total    = (int) mysqli_fetch_assoc($resTotal)['total'];

    $sisa = 12 - $total;

    if ($total >= 12) {
        $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Cuti tahunan habis.'];
    } elseif ($lamaCuti > $maxCuti) {
        $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>"Melebihi maksimal {$maxCuti} hari."];
    } elseif ($lamaCuti > $sisa) {
        $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>"Sisa cuti hanya {$sisa} hari."];
    } else {
        $_SESSION['toast'] = $insert()
            ? ['type'=>'success','title'=>'Berhasil!','text'=>'Pengajuan berhasil.']
            : ['type'=>'error','title'=>'Gagal!','text'=>'Gagal simpan.'];
    }

} else {

    if ($lamaCuti > $maxCuti) {
        $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>"Melebihi maksimal {$maxCuti} hari."];
    } else {
        $_SESSION['toast'] = $insert()
            ? ['type'=>'success','title'=>'Berhasil!','text'=>'Pengajuan berhasil.']
            : ['type'=>'error','title'=>'Gagal!','text'=>'Gagal simpan.'];
    }

}

header('Location: ' . base_url('index.php?menu=pengajuan_cuti'));
exit;