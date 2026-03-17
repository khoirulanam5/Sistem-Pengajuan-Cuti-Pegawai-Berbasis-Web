<?php
session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
    die('Akses tidak diizinkan.');
}

$tgl_awal    = mysqli_real_escape_string($con, $_GET['tgl_awal']    ?? '');
$tgl_akhir   = mysqli_real_escape_string($con, $_GET['tgl_akhir']   ?? '');
$id_karyawan = mysqli_real_escape_string($con, $_GET['id_karyawan'] ?? '');

if (!$tgl_awal || !$tgl_akhir || !$id_karyawan) {
    die('Parameter tidak lengkap.');
}

$where_karyawan = $id_karyawan !== 'Semua'
    ? "AND a.id_karyawan = '$id_karyawan'" : '';

$sql = mysqli_query($con,
    "SELECT * FROM tb_pengajuan_cuti a
     JOIN tb_karyawan   b ON a.id_karyawan  = b.id_karyawan
     JOIN tb_jenis_cuti c ON a.id_jenis_cuti = c.id_jenis_cuti
     JOIN tb_devisi     d ON b.id_devisi     = d.id_devisi
     WHERE a.tgl_pengajuan BETWEEN '$tgl_awal' AND '$tgl_akhir'
     $where_karyawan
     ORDER BY a.id_pengajuan_cuti DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Cuti: <?= htmlspecialchars($tgl_awal) ?> s/d <?= htmlspecialchars($tgl_akhir) ?></title>
    <link href="../../assets/img/logo.png" rel="icon">
    <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-size: 13px; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td width="15%">
                        <img src="../../assets/img/logo.png" alt="logo" width="80">
                    </td>
                    <td class="text-center">
                        <strong>Dinas Kesehatan Kabupaten Kudus</strong><br>
                        Jl. Diponegoro No.15, Nganguk, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah 59312<br>
                        Telp: (0291) 438152
                    </td>
                </tr>
            </tbody>
        </table>
        <hr>

        <h3 class="text-center">LAPORAN DATA PENGAJUAN CUTI</h3>
        <h5 class="text-center mb-4">
            Periode <?= htmlspecialchars($tgl_awal) ?> s/d <?= htmlspecialchars($tgl_akhir) ?>
        </h5>

        <table class="table table-bordered w-100">
            <thead>
                <tr class="text-center">
                    <th>No.</th>
                    <th>Nama Pegawai</th>
                    <th>Divisi - Jabatan</th>
                    <th>Tgl Pengajuan</th>
                    <th>Tanggal Cuti</th>
                    <th>Lama</th>
                    <th>Jenis Cuti</th>
                    <th>Keterangan</th>
                    <th>Tgl Validasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_array($sql)):
            ?>
                <tr class="text-center">
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nm_karyawan']) ?></td>
                    <td><?= htmlspecialchars($row['nm_devisi']) ?> - <?= htmlspecialchars($row['jabatan']) ?></td>
                    <td><?= htmlspecialchars($row['tgl_pengajuan']) ?></td>
                    <td><?= htmlspecialchars($row['tgl_cuti_awal']) ?> s/d <?= htmlspecialchars($row['tgl_cuti_akhir']) ?></td>
                    <td><?= htmlspecialchars($row['lama_cuti']) ?> Hari</td>
                    <td><?= htmlspecialchars($row['nm_jenis_cuti']) ?></td>
                    <td><?= htmlspecialchars($row['keperluan_cuti']) ?></td>
                    <td><?= htmlspecialchars($row['tgl_validasi']) ?></td>
                    <td><?= htmlspecialchars($row['status_pengajuan']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <div class="text-end mt-4 me-4">
            <p>Kudus, <?= date('d F Y') ?></p>
            <p>Penanggung Jawab Dinas Kesehatan</p>
            <p style="margin-top:80px;"><strong>dr. ANDINI ARIDEWI, M.Kes</strong></p>
        </div>
    </div>

    <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>window.print();</script>
</body>
</html>