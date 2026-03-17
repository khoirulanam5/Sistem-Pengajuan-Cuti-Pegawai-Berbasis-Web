<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Divisi Kerja</h5>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button type="button" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </button>
                    </div>
                </div>

                <table id="tableDivisi" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Divisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no   = 1;
                    $view = list_devisi();
                    while ($row = mysqli_fetch_array($view)):
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_devisi']) ?></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Aksi
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button class="dropdown-item btn-edit"
                                                data-id="<?= $row['id_devisi'] ?>">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item btn-hapus"
                                                data-id="<?= $row['id_devisi'] ?>"
                                                data-nama="<?= htmlspecialchars($row['nm_devisi']) ?>">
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Tambah Data Divisi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/admin/devisi_tambah.php" method="POST">
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Divisi</label>
                        <div class="col-sm-8">
                            <input type="text" name="nm_devisi" class="form-control" autocomplete="off" required>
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
    <div class="modal-dialog">
        <div class="modal-content" id="modalEditContent"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).on('click', '.btn-edit', function () {
        $.ajax({
            type: 'POST', url: 'menu/admin/devisi_detail.php',
            data: { id_parameter: $(this).data('id') },
            success: html => { $('#modalEditContent').html(html); $('#modalEdit').modal('show'); },
            error: () => Swal.fire('Error', 'Gagal memuat data edit.', 'error')
        });
    });

    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id'), nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Divisi?', text: `Data "${nama}" akan dihapus permanen!`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                type: 'POST', url: 'proses/admin/devisi_hapus.php', data: { id },
                success: () => Swal.fire({ title: 'Berhasil!', text: `"${nama}" dihapus.`, icon: 'success', showConfirmButton: false, timer: 1500 }).then(() => location.reload()),
                error: () => Swal.fire('Error', 'Gagal menghapus data.', 'error')
            });
        });
    });
</script>