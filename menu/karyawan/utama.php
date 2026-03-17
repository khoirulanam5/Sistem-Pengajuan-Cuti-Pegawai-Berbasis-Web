<?php
// $con tersedia dari global scope
$id_user     = mysqli_real_escape_string($con, $_SESSION['user']['id_user']);
$dt_karyawan = mysqli_fetch_array(mysqli_query($con,
    "SELECT id_karyawan FROM tb_karyawan WHERE id_user = '$id_user' LIMIT 1"
));
$id_karyawan = mysqli_real_escape_string($con, $dt_karyawan['id_karyawan'] ?? '');

$dt_cuti = mysqli_fetch_array(mysqli_query($con,
    "SELECT SUM(a.lama_cuti) AS total_cuti
     FROM tb_pengajuan_cuti a
     JOIN tb_jenis_cuti b ON a.id_jenis_cuti = b.id_jenis_cuti
     WHERE a.id_karyawan       = '$id_karyawan'
     AND   a.status_pengajuan  = 'Diterima'
     AND   b.status_jenis_cuti = 'Normatif'"
));
$terpakai = (int) ($dt_cuti['total_cuti'] ?? 0);
$sisa     = 12 - $terpakai;

$dt_total = mysqli_fetch_array(mysqli_query($con,
    "SELECT COUNT(id_pengajuan_cuti) AS total
     FROM tb_pengajuan_cuti
     WHERE id_karyawan = '$id_karyawan'"
));
?>

<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-xxl-4 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Jatah Cuti Normatif / Tahunan</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $sisa ?> Hari Tersisa</h5>
                                <small class="text-muted"><?= $terpakai ?> dari 12 hari terpakai</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Pengajuan</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bell"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $dt_total['total'] ?> Pengajuan</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-12">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Cuti Diterima</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bookmark-check"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $terpakai ?> Hari</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>