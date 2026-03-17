<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_karyawan   = (int)  ($_POST['id_karyawan']  ?? 0);
$nm_karyawan   = trim($_POST['nm_karyawan']      ?? '');
$nis           = trim($_POST['NIS']              ?? '');
$id_devisi     = (int)  ($_POST['id_devisi']     ?? 0);
$jabatan       = trim($_POST['jabatan']          ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin']    ?? '');
$alamat        = trim($_POST['alamat']           ?? '');
$no_karyawan   = trim($_POST['no_karyawan']      ?? '');
$foto_old      = trim($_POST['foto_old']         ?? '');
$allowedGender = ['Pria', 'Wanita'];

if ($id_karyawan === 0 || empty($nm_karyawan) || empty($nis)
    || $id_devisi === 0 || !in_array($jenis_kelamin, $allowedGender, true)) {
    $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Data tidak lengkap atau tidak valid.'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// Handle upload foto
$uploadDir = __DIR__ . '/../../assets/img/foto_karyawan/';
$nama_foto = $foto_old;

if (!empty($_FILES['foto_karyawan']['name'])) {
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext        = strtolower(pathinfo($_FILES['foto_karyawan']['name'], PATHINFO_EXTENSION));
    $tmpPath    = $_FILES['foto_karyawan']['tmp_name'];

    if (!in_array($ext, $allowedExt, true)) {
        $_SESSION['toast'] = ['type' => 'warning', 'title' => 'Peringatan!', 'text' => 'Format foto tidak didukung.'];
        header('Location: ' . base_url('index.php?menu=karyawan'));
        exit;
    }

    $nama_foto = date('YmdHis') . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $nm_karyawan) . '.' . $ext;

    if (!move_uploaded_file($tmpPath, $uploadDir . $nama_foto)) {
        $_SESSION['toast'] = ['type' => 'error', 'title' => 'Gagal!', 'text' => 'Upload foto gagal.'];
        header('Location: ' . base_url('index.php?menu=karyawan'));
        exit;
    }

    if (!empty($foto_old) && file_exists($uploadDir . $foto_old)) {
        unlink($uploadDir . $foto_old);
    }
}

$stmt = mysqli_prepare($con,
    "UPDATE tb_karyawan
     SET id_devisi     = ?,
         jabatan       = ?,
         nm_karyawan   = ?,
         NIS           = ?,
         alamat        = ?,
         no_karyawan   = ?,
         jenis_kelamin = ?,
         foto_karyawan = ?
     WHERE id_karyawan = ?"
);
mysqli_stmt_bind_param($stmt, 'isssssssi',
    $id_devisi, $jabatan, $nm_karyawan, $nis,
    $alamat, $no_karyawan, $jenis_kelamin, $nama_foto, $id_karyawan
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['toast'] = ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Data karyawan berhasil diperbarui.'];
} else {
    $errNo  = mysqli_errno($con);
    $errMsg = mysqli_error($con);

    if ($errNo === 1062) {
        if (str_contains($errMsg, 'NIS')) {
            $text = 'NIS sudah digunakan oleh karyawan lain.';
        } elseif (str_contains($errMsg, 'no_karyawan')) {
            $text = 'Nomor HP sudah digunakan.';
        } else {
            $text = 'Data duplikat ditemukan.';
        }
    } else {
        $text = 'Data karyawan gagal diperbarui.';
    }

    $_SESSION['toast'] = ['type' => 'error', 'title' => 'Gagal!', 'text' => $text];
}

header('Location: ' . base_url('index.php?menu=karyawan'));
exit;