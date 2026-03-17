<?php
// $con tersedia dari global scope
$id_user = mysqli_real_escape_string($con, $_SESSION['user']['id_user']);
$data    = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_karyawan WHERE id_user = '$id_user' LIMIT 1"
));

if (!function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $map = [
            'Pengajuan' => 'bg-warning text-dark',
            'Proses'    => 'bg-info text-dark',
            'Diterima'  => 'bg-success',
            'Ditolak'   => 'bg-danger',
        ];
        $class = $map[$status] ?? 'bg-secondary';
        return '<span class="badge ' . $class . '">' . htmlspecialchars($status) . '</span>';
    }
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Pengajuan Cuti</h5>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button type="button" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-lg"></i> Buat Pengajuan
                        </button>
                    </div>
                </div>

                <table id="tablePengajuan" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Tgl Pengajuan</th>
                            <th>Tanggal Cuti</th>
                            <th>Lama</th>
                            <th>Jenis Cuti</th>
                            <th>Foto Bukti</th>
                            <th>Validasi Admin</th>
                            <th>Validasi Pemimpin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no   = 1;
                    $view = list_pengajuan_cuti();
                    while ($row = mysqli_fetch_array($view)):
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_karyawan']) ?></td>
                            <td><?= htmlspecialchars($row['tgl_pengajuan']) ?></td>
                            <td>
                                <?= htmlspecialchars($row['tgl_cuti_awal']) ?>
                                s/d
                                <?= htmlspecialchars($row['tgl_cuti_akhir']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['lama_cuti']) ?> Hari</td>
                            <td><?= htmlspecialchars($row['nm_jenis_cuti']) ?></td>
                            <td>
                                <?php if (!empty($row['foto_bukti'])): ?>
                                    <?php $foto = 'assets/img/foto_bukti/' . htmlspecialchars($row['foto_bukti']); ?>
                                    <a href="<?= $foto ?>" download>
                                        <img src="<?= $foto ?>" class="rounded"
                                            style="width:50px; height:50px; object-fit:cover;" alt="Bukti">
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Tidak Ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $valAdmin = $row['validasi_admin'] ?? '';

                                if (empty($valAdmin)) {
                                    echo '<span class="badge bg-warning">Menunggu Admin</span>';
                                } elseif ($valAdmin === 'Diterima') {
                                    echo '<span class="badge bg-success">Diterima Admin</span>';
                                } elseif ($valAdmin === 'Ditolak') {
                                    echo '<span class="badge bg-danger">Ditolak Admin</span>';
                                } else {
                                    echo badge_status($valAdmin);
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                $valPimpinan = $row['validasi_pemimpin'] ?? '';

                                if (empty($valPimpinan)) {
                                    echo '<span class="badge bg-info text-dark">Menunggu Pemimpin</span>';
                                } elseif ($valPimpinan === 'Disetujui') {
                                    echo '<span class="badge bg-success">Disetujui Pemimpin</span>';
                                } elseif ($valPimpinan === 'Ditolak') {
                                    echo '<span class="badge bg-danger">Ditolak Pemimpin</span>';
                                } else {
                                    echo badge_status($valPimpinan);
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status_pengajuan'] === 'Pengajuan'): ?>
                                    <button class="btn btn-warning btn-sm btn-edit"
                                        data-id="<?= $row['id_pengajuan_cuti'] ?>">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                <?php elseif ($row['status_pengajuan'] === 'Proses'): ?>
                                    <span class="badge bg-info text-dark">Divalidasi Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Divalidasi Pemimpin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Buat Pengajuan Cuti</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/karyawan/pengajuan_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Karyawan</label>
                        <div class="col-sm-8">
                            <input type="hidden" name="id_karyawan" value="<?= htmlspecialchars($data['id_karyawan']) ?>">
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($data['nm_karyawan']) ?>" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Tanggal Pengajuan</label>
                        <div class="col-sm-8">
                            <input type="date" name="tgl_pengajuan" class="form-control"
                                   value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Jenis Cuti</label>
                        <div class="col-sm-8">
                            <select name="id_jenis_cuti" id="id_jenis_cuti" class="form-select" required>
                                <option value="">Pilih Jenis Cuti</option>
                                <?php
                                $view_cuti = list_jenis_cuti();
                                while ($jc = mysqli_fetch_array($view_cuti)):
                                ?>
                                    <option value="<?= $jc['id_jenis_cuti'] ?>">
                                        <?= htmlspecialchars($jc['nm_jenis_cuti']) ?>
                                        — Maks <?= $jc['durasi_cuti_max'] ?> Hari
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="ket_jenis_cuti"></div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Tanggal Mulai Cuti</label>
                        <div class="col-sm-8">
                            <input type="date" name="tgl_awal" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Tanggal Selesai Cuti</label>
                        <div class="col-sm-8">
                            <input type="date" name="tgl_akhir" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">
                            Foto Bukti Surat Izin
                            <small class="text-danger">— jika diperlukan</small>
                        </label>
                        <div class="col-sm-8">
                            <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modalEditContent">
            <!-- Konten diisi AJAX -->
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $('#id_jenis_cuti').on('change', function () {
        const id = $(this).val();
        if (!id) { $('#ket_jenis_cuti').html(''); return; }
        $.get('menu/karyawan/get_keterangan_jenis_cuti.php', { id }, function (html) {
            $('#ket_jenis_cuti').html(html);
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            type   : 'POST',
            url    : 'menu/admin/pengajuan_cuti_detail.php',
            data   : { id_parameter: id },
            success: function (html) {
                $('#modalEditContent').html(html);
                $('#modalEdit').modal('show');
            },
            error: function () {
                Swal.fire('Error', 'Gagal memuat data.', 'error');
            }
        });
    });
</script>