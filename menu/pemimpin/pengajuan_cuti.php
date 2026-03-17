<?php
// $con tersedia dari global scope
if (!function_exists('badge_status')) {
    function badge_status(string $status): string
    {
        $map = [
            'Pengajuan' => 'bg-warning text-dark',
            'Proses'    => 'bg-info text-dark',
            'Diterima'  => 'bg-success',
            'Ditolak'   => 'bg-danger',
        ];
        return '<span class="badge ' . ($map[$status] ?? 'bg-secondary') . '">'
             . htmlspecialchars($status) . '</span>';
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
                            <td>
                                <?php if ($row['status_pengajuan'] === 'Diterima'): ?>
                                    <strong class="text-primary"><?= htmlspecialchars($row['tgl_pengajuan']) ?></strong>
                                <?php else: ?>
                                    <?= htmlspecialchars($row['tgl_pengajuan']) ?>
                                <?php endif; ?>
                            </td>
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
                                } elseif ($valPimpinan === 'Diterima') {
                                    echo '<span class="badge bg-success">Diterima Pemimpin</span>';
                                } elseif ($valPimpinan === 'Ditolak') {
                                    echo '<span class="badge bg-danger">Ditolak Pemimpin</span>';
                                } else {
                                    echo badge_status($valPimpinan);
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($row['status_pengajuan'] === 'Proses'): ?>
                                    <button class="btn btn-warning btn-sm btn-edit"
                                        data-id="<?= $row['id_pengajuan_cuti'] ?>">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-danger btn-sm btn-hapus"
                                        data-id="<?= $row['id_pengajuan_cuti'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nm_karyawan']) ?>"
                                        data-tgl="<?= htmlspecialchars($row['tgl_pengajuan']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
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

<!-- Modal Validasi -->
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modalEditContent"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).on('click', '.btn-edit', function () {
        $.ajax({
            type: 'POST', url: 'menu/pemimpin/pengajuan_cuti_detail.php',
            data: { id_parameter: $(this).data('id') },
            success: html => { $('#modalEditContent').html(html); $('#modalEdit').modal('show'); },
            error: () => Swal.fire('Error', 'Gagal memuat data.', 'error')
        });
    });

    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id'), nama = $(this).data('nama'), tgl = $(this).data('tgl');
        Swal.fire({
            title: 'Hapus Pengajuan?',
            text: `Data cuti "${nama}" tanggal ${tgl} akan dihapus permanen!`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                type: 'POST', url: 'proses/pemimpin/pengajuan_cuti_hapus.php', data: { id },
                success: () => Swal.fire({ title: 'Berhasil!', text: 'Data pengajuan telah dihapus.', icon: 'success', showConfirmButton: false, timer: 1500 }).then(() => location.reload()),
                error: () => Swal.fire('Error', 'Gagal menghapus data.', 'error')
            });
        });
    });
</script>