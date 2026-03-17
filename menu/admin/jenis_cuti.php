<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Jenis Cuti</h5>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button type="button" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </button>
                    </div>
                </div>

                <table id="tableJenisCuti" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Jenis Cuti</th>
                            <th>Status</th>
                            <th>Durasi Maks</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no   = 1;
                    $view = list_jenis_cuti();
                    while ($row = mysqli_fetch_array($view)):
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_jenis_cuti']) ?></td>
                            <td>
                                <?php if ($row['status_jenis_cuti'] === 'Normatif'): ?>
                                    <span class="badge bg-success">Normatif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non Normatif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['durasi_cuti_max']) ?> Hari</td>
                            <td><?= htmlspecialchars($row['ket_jenis_cuti']) ?></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle"
                                        data-bs-toggle="dropdown">Aksi</button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button class="dropdown-item btn-edit"
                                                data-id="<?= $row['id_jenis_cuti'] ?>">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item btn-hapus"
                                                data-id="<?= $row['id_jenis_cuti'] ?>"
                                                data-nama="<?= htmlspecialchars($row['nm_jenis_cuti']) ?>">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </li>
                                    </ul>
                                </div>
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
                <h5 class="modal-title fw-bold">Tambah Data Jenis Cuti</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/admin/jenis_cuti_tambah.php" method="POST">
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Jenis Cuti</label>
                        <div class="col-sm-8">
                            <input type="text" name="nm_jenis_cuti" class="form-control" autocomplete="off" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Durasi Maksimal (Hari)</label>
                        <div class="col-sm-8">
                            <input type="number" name="durasi_cuti_max" class="form-control" min="1" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Keterangan</label>
                        <div class="col-sm-8">
                            <input type="text" name="ket_jenis_cuti" class="form-control" autocomplete="off" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Status Cuti</label>
                        <div class="col-sm-8">
                            <select name="status_jenis_cuti" class="form-select" required>
                                <option value="Normatif">Normatif</option>
                                <option value="Non Normatif">Non Normatif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" id="modalEditContent"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).on('click', '.btn-edit', function () {
        $.ajax({
            type: 'POST', url: 'menu/admin/jenis_cuti_detail.php',
            data: { id_parameter: $(this).data('id') },
            success: html => { $('#modalEditContent').html(html); $('#modalEdit').modal('show'); },
            error: () => Swal.fire('Error', 'Gagal memuat data edit.', 'error')
        });
    });

    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id'), nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Jenis Cuti?', text: `Data "${nama}" akan dihapus permanen!`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                type: 'POST', url: 'proses/admin/jenis_cuti_hapus.php', data: { id },
                success: () => Swal.fire({ title: 'Berhasil!', text: `"${nama}" dihapus.`, icon: 'success', showConfirmButton: false, timer: 1500 }).then(() => location.reload()),
                error: () => Swal.fire('Error', 'Gagal menghapus data.', 'error')
            });
        });
    });
</script>