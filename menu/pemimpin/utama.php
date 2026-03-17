<?php
// $con tersedia dari global scope
$bulan = date('m');
$tahun = date('Y');

$q1 = mysqli_query($con, "SELECT COUNT(id_karyawan) AS total FROM tb_karyawan");
if (!$q1) die('Query error: ' . mysqli_error($con));
$total_karyawan = mysqli_fetch_array($q1)['total'];

$q2 = mysqli_query($con,
    "SELECT COUNT(id_pengajuan_cuti) AS total FROM tb_pengajuan_cuti
     WHERE MONTH(tgl_pengajuan) = '$bulan'
     AND YEAR(tgl_pengajuan) = '$tahun'
     AND status_pengajuan = 'Proses'"
);
if (!$q2) die('Query error: ' . mysqli_error($con));
$menunggu_validasi = mysqli_fetch_array($q2)['total'];

$q3 = mysqli_query($con,
    "SELECT COUNT(id_pengajuan_cuti) AS total FROM tb_pengajuan_cuti
     WHERE MONTH(tgl_pengajuan) = '$bulan'
     AND YEAR(tgl_pengajuan) = '$tahun'
     AND tgl_validasi IS NOT NULL
     AND tgl_validasi != '0000-00-00'"
);
if (!$q3) die('Query error: ' . mysqli_error($con));
$total_tervalidasi = mysqli_fetch_array($q3)['total'];

$chart_data = [];
for ($i = 1; $i <= 12; $i++) {
    $res = mysqli_fetch_array(mysqli_query($con,
        "SELECT COUNT(id_pengajuan_cuti) AS total FROM tb_pengajuan_cuti
         WHERE YEAR(tgl_pengajuan) = '$tahun'
         AND MONTH(tgl_pengajuan) = '$i'"
    ));
    $chart_data[] = (int) $res['total'];
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <div class="col-xxl-4 col-md-6">
                <div class="card info-card sales-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Karyawan</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $total_karyawan ?> Karyawan</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-md-6">
                <div class="card info-card revenue-card">
                    <div class="card-body">
                        <h5 class="card-title">Menunggu Validasi <small class="text-muted">Bulan Ini</small></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bell"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $menunggu_validasi ?> Pengajuan</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-12">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Cuti Tervalidasi <small class="text-muted">Bulan Ini</small></h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-bookmark-check"></i>
                            </div>
                            <div class="ps-3">
                                <h5 class="mb-0"><?= $total_tervalidasi ?> Tervalidasi</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pengajuan Cuti Tahun <?= $tahun ?></h5>
                        <div id="reportsChart"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
window.addEventListener('load', () => {
    const chartEl = document.querySelector('#reportsChart');
    if (chartEl && typeof ApexCharts !== 'undefined') {
        new ApexCharts(chartEl, {
            series: [{ name: 'Pengajuan Cuti', data: <?= json_encode($chart_data) ?> }],
            chart : { height: 350, type: 'area', toolbar: { show: false } },
            colors: ['#4154f1'],
            fill  : { type: 'gradient', gradient: { opacityFrom: 0.3, opacityTo: 0.1 } },
            stroke: { curve: 'smooth', width: 2 },
            markers   : { size: 4 },
            dataLabels: { enabled: false },
            xaxis: {
                categories: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des']
            },
            tooltip: { y: { formatter: val => val + ' pengajuan' } }
        }).render();
    }
});
</script>