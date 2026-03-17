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

// Ambil input
$nm_karyawan   = trim($_POST['nm_karyawan'] ?? '');
$nis           = trim($_POST['NIS'] ?? '');
$username      = trim($_POST['username'] ?? '');
$password      = $_POST['password'] ?? '';
$id_devisi     = (int) ($_POST['id_devisi'] ?? 0);
$jabatan       = trim($_POST['jabatan'] ?? '');
$jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$no_karyawan   = trim($_POST['no_karyawan'] ?? '');

$allowedGender = ['Pria', 'Wanita'];

// Validasi
if (
    $nm_karyawan === '' || $nis === '' || $username === '' || $password === ''
    || $id_devisi === 0 || !in_array($jenis_kelamin, $allowedGender, true)
) {
    $_SESSION['toast'] = [
        'type' => 'warning',
        'title' => 'Peringatan!',
        'text' => 'Data tidak lengkap.'
    ];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// Cek NIS
$stmt = mysqli_prepare($con, "SELECT id_karyawan FROM tb_karyawan WHERE NIS=?");
mysqli_stmt_bind_param($stmt, 's', $nis);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'NIS sudah digunakan'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// Cek username
$stmt = mysqli_prepare($con, "SELECT id_user FROM tb_user WHERE username=?");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Username sudah digunakan'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// Upload foto
if (empty($_FILES['foto_karyawan']['name'])) {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Foto wajib diupload'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

$dir = __DIR__ . '/../../assets/img/foto_karyawan/';
$ext = strtolower(pathinfo($_FILES['foto_karyawan']['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','webp'];

if (!in_array($ext, $allowed, true)) {
    $_SESSION['toast'] = ['type'=>'warning','title'=>'Peringatan!','text'=>'Format foto tidak valid'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

$nama_foto = time().'_'.preg_replace('/[^a-zA-Z0-9]/','_',$nm_karyawan).'.'.$ext;

if (!move_uploaded_file($_FILES['foto_karyawan']['tmp_name'], $dir.$nama_foto)) {
    $_SESSION['toast'] = ['type'=>'error','title'=>'Gagal!','text'=>'Upload gagal'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

// HASH PASSWORD
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = mysqli_prepare($con,
    "INSERT INTO tb_user (username,password,nm_pengguna,level) VALUES (?,?,?,'karyawan')"
);
mysqli_stmt_bind_param($stmt,'sss',$username,$passwordHash,$nm_karyawan);

if (!mysqli_stmt_execute($stmt)) {
    unlink($dir.$nama_foto);
    $_SESSION['toast'] = ['type'=>'error','title'=>'Gagal!','text'=>'Gagal simpan user'];
    header('Location: ' . base_url('index.php?menu=karyawan'));
    exit;
}

$id_user = mysqli_insert_id($con);

// Insert karyawan
$stmt = mysqli_prepare($con,
    "INSERT INTO tb_karyawan
    (id_user,id_devisi,jabatan,nm_karyawan,NIS,alamat,no_karyawan,jenis_kelamin,foto_karyawan)
    VALUES (?,?,?,?,?,?,?,?,?)"
);

mysqli_stmt_bind_param($stmt,'iisssssss',
    $id_user,$id_devisi,$jabatan,$nm_karyawan,
    $nis,$alamat,$no_karyawan,$jenis_kelamin,$nama_foto
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['toast'] = ['type'=>'success','title'=>'Berhasil!','text'=>'Data berhasil ditambahkan'];
} else {
    mysqli_query($con,"DELETE FROM tb_user WHERE id_user=$id_user");
    unlink($dir.$nama_foto);
    $_SESSION['toast'] = ['type'=>'error','title'=>'Gagal!','text'=>'Gagal simpan karyawan'];
}

header('Location: ' . base_url('index.php?menu=karyawan'));
exit;