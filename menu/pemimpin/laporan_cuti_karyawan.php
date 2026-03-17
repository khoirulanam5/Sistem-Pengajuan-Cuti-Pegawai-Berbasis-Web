<?php
// $con tersedia dari global scope
$tgl_awal    = mysqli_real_escape_string($con, $_POST['tgl_awal']    ?? '');
$tgl_akhir   = mysqli_real_escape_string($con, $_POST['tgl_akhir']   ?? '');
$id_karyawan = mysqli_real_escape_string($con, $_POST['id_karyawan'] ?? '');
$tampil      = isset($_POST['tampil_data']);
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">
                    Hai <strong><?= htmlspecialchars($_SESSION['user']['nm_pengguna']) ?></strong>,
                    silakan lihat laporan total cuti karyawan!
                </h4>

                <form action="" method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-4">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control"
                                   value="<?= htmlspecialchars($tgl_awal) ?>" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control"
                                   value="<?= htmlspecialchars($tgl_akhir) ?>" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Karyawan</label>
                            <select name="id_karyawan" class="form-select" required>
                                <option value="">Pilih Karyawan</option>
                                <option value="Semua" <?= $id_karyawan === 'Semua' ? 'selected' : '' ?>>
                                    Semua Karyawan
                                </option>
                                <?php
                                $opt = list_karyawan();
                                while ($k = mysqli_fetch_array($opt)):
                                ?>
                                    <option value="<?= $k['id_karyawan'] ?>"
                                        <?= $id_karyawan == $k['id_karyawan'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['nm_karyawan']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" name="tampil_data" class="btn btn-success">
                            <i class="bi bi-search"></i> Tampil Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <?php if ($tampil && $tgl_awal && $tgl_akhir && $id_karyawan): ?>
    <?php
    $where_karyawan = $id_karyawan !== 'Semua'
        ? "AND a.id_karyawan = '$id_karyawan'" : '';

    $view = mysqli_query($con,
        "SELECT a.*, b.nm_devisi FROM tb_karyawan a
         JOIN tb_devisi b ON a.id_devisi = b.id_devisi
         WHERE 1 $where_karyawan
         ORDER BY a.id_karyawan DESC"
    );

    if ($id_karyawan === 'Semua') {
        $nama = 'Semua Karyawan';
    } else {
        $dt = mysqli_fetch_array(mysqli_query($con,
            "SELECT nm_karyawan FROM tb_karyawan WHERE id_karyawan = '$id_karyawan' LIMIT 1"
        ));
        $nama = $dt['nm_karyawan'] ?? '-';
    }
    ?>

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-8">
                        <h5 class="fw-bold mb-1">
                            Laporan Total Cuti:
                            <?= htmlspecialchars($tgl_awal) ?> s/d <?= htmlspecialchars($tgl_akhir) ?>
                        </h5>
                        <h6 class="text-muted">Karyawan: <?= htmlspecialchars($nama) ?></h6>
                    </div>
                    <div class="col-sm-4 text-end">
                        <a href="menu/pemimpin/laporan_cuti_karyawan_cetak.php?tgl_awal=<?= urlencode($tgl_awal) ?>&tgl_akhir=<?= urlencode($tgl_akhir) ?>&id_karyawan=<?= urlencode($id_karyawan) ?>"
                           target="_blank" class="btn btn-warning">
                            <i class="bi bi-printer"></i> Cetak
                        </a>
                    </div>
                </div>

                <table id="tableTotalCuti" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Divisi - Jabatan</th>
                            <th>Total Cuti Normatif (Hari)</th>
                            <th>Total Cuti Non Normatif (Hari)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_array($view)):
                        $id = mysqli_real_escape_string($con, $row['id_karyawan']);

                        $normatif = mysqli_fetch_array(mysqli_query($con,
                            "SELECT SUM(a.lama_cuti) AS total
                             FROM tb_pengajuan_cuti a
                             JOIN tb_jenis_cuti b ON a.id_jenis_cuti = b.id_jenis_cuti
                             WHERE b.status_jenis_cuti = 'Normatif'
                             AND   a.status_pengajuan != 'Pengajuan'
                             AND   a.id_karyawan       = '$id'
                             AND   a.tgl_pengajuan BETWEEN '$tgl_awal' AND '$tgl_akhir'"
                        ));
                        $non_normatif = mysqli_fetch_array(mysqli_query($con,
                            "SELECT SUM(a.lama_cuti) AS total
                             FROM tb_pengajuan_cuti a
                             JOIN tb_jenis_cuti b ON a.id_jenis_cuti = b.id_jenis_cuti
                             WHERE b.status_jenis_cuti = 'Non Normatif'
                             AND   a.status_pengajuan != 'Pengajuan'
                             AND   a.id_karyawan       = '$id'
                             AND   a.tgl_pengajuan BETWEEN '$tgl_awal' AND '$tgl_akhir'"
                        ));
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_karyawan']) ?></td>
                            <td><?= htmlspecialchars($row['nm_devisi']) ?> - <?= htmlspecialchars($row['jabatan']) ?></td>
                            <td><?= $normatif['total'] ?? 0 ?></td>
                            <td><?= $non_normatif['total'] ?? 0 ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
    <?php endif; ?>
</div>