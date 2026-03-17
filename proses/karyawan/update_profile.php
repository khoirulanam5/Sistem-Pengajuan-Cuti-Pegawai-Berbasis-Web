<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../../config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('index.php?menu=data_diri'));
    exit;
}

if (empty($_SESSION['user']['id_user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$id_user     = (int) ($_POST['id_user'] ?? 0);
$id_karyawan = (int) ($_POST['id_karyawan'] ?? 0);
$no_karyawan = trim($_POST['no_karyawan'] ?? '');
$alamat      = trim($_POST['alamat'] ?? '');
$username    = trim($_POST['username'] ?? '');
$password    = $_POST['password'] ?? ''; // ❗ TANPA TRIM
$foto_old    = $_POST['foto_old'] ?? '';

if ($id_user === 0 || $username === '') {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Data tidak valid'];
    header('Location: ' . base_url('index.php?menu=data_diri'));
    exit;
}

/* =====================
   UPLOAD FOTO
===================== */
$dir = __DIR__ . '/../../assets/img/foto_karyawan/';
$allowed = ['jpg','jpeg','png','webp'];
$nama_foto = $foto_old;

if (!empty($_FILES['foto_karyawan']['name'])) {

    $ext = strtolower(pathinfo($_FILES['foto_karyawan']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed, true)) {
        $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Format foto tidak valid'];
        header('Location: ' . base_url('index.php?menu=data_diri'));
        exit;
    }

    $nama_foto = time().'_'.$id_user.'.'.$ext;

    if (!move_uploaded_file($_FILES['foto_karyawan']['tmp_name'], $dir.$nama_foto)) {
        $_SESSION['toast'] = ['type'=>'error','title'=>'Gagal!','text'=>'Upload gagal'];
        header('Location: ' . base_url('index.php?menu=data_diri'));
        exit;
    }

    if (!empty($foto_old) && file_exists($dir.$foto_old)) {
        unlink($dir.$foto_old);
    }
}

/* =====================
   UPDATE KARYAWAN
===================== */
$stmt = mysqli_prepare($con,
    "UPDATE tb_karyawan 
     SET alamat=?, no_karyawan=?, foto_karyawan=? 
     WHERE id_user=?"
);

mysqli_stmt_bind_param($stmt,'sssi',$alamat,$no_karyawan,$nama_foto,$id_user);
mysqli_stmt_execute($stmt);

/* =====================
   UPDATE USER
===================== */

// cek username duplicate
$cek = mysqli_prepare($con, "SELECT id_user FROM tb_user WHERE username=? AND id_user!=?");
mysqli_stmt_bind_param($cek,'si',$username,$id_user);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Username sudah dipakai'];
    header('Location: ' . base_url('index.php?menu=data_diri'));
    exit;
}

if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($con,
        "UPDATE tb_user SET username=?, password=? WHERE id_user=?"
    );
    mysqli_stmt_bind_param($stmt,'ssi',$username,$hash,$id_user);
} else {
    $stmt = mysqli_prepare($con,
        "UPDATE tb_user SET username=? WHERE id_user=?"
    );
    mysqli_stmt_bind_param($stmt,'si',$username,$id_user);
}

if (mysqli_stmt_execute($stmt)) {

    $_SESSION['user']['username'] = $username;

    $_SESSION['toast'] = [
        'type'=>'success',
        'title'=>'Berhasil!',
        'text'=>'Data berhasil diperbarui'
    ];

} else {
    $_SESSION['toast'] = [
        'type'=>'error',
        'title'=>'Gagal!',
        'text'=>'Update gagal'
    ];
}

header('Location: ' . base_url('index.php?menu=data_diri'));
exit;