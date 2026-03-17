<?php
// $con tersedia dari global scope
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Karyawan</h5>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button type="button" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </button>
                    </div>
                </div>

                <table id="tableKaryawan" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>NIS</th>
                            <th>Divisi</th>
                            <th>Jabatan</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no   = 1;
                    $view = list_karyawan();
                    while ($row = mysqli_fetch_array($view)):
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_karyawan']) ?></td>
                            <td><?= htmlspecialchars($row['NIS']) ?></td>
                            <td><?= htmlspecialchars($row['nm_devisi']) ?></td>
                            <td><?= htmlspecialchars($row['jabatan']) ?></td>
                            <td>
                                <?php if ($row['jenis_kelamin'] === 'Pria'): ?>
                                    <span class="badge bg-primary">Pria</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Wanita</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['no_karyawan']) ?></td>
                            <td>
                                <img src="assets/img/foto_karyawan/<?= htmlspecialchars($row['foto_karyawan']) ?>"
                                     class="rounded" style="width:50px; height:50px; object-fit:cover;">
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle"
                                        data-bs-toggle="dropdown">Aksi</button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <button class="dropdown-item btn-edit"
                                                data-id="<?= $row['id_karyawan'] ?>">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item btn-hapus"
                                                data-id="<?= $row['id_karyawan'] ?>"
                                                data-nama="<?= htmlspecialchars($row['nm_karyawan']) ?>">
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
                <h5 class="modal-title fw-bold">Tambah Data Karyawan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/admin/karyawan_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Karyawan</label>
                        <div class="col-sm-8">
                            <input type="text" name="nm_karyawan" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">NIS</label>
                        <div class="col-sm-8">
                            <input type="text" name="NIS" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                            <input type="text" name="username" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Divisi</label>
                        <div class="col-sm-8">
                            <select name="id_devisi" class="form-select" required>
                                <option value="">Pilih Divisi</option>
                                <?php
                                $vd = list_devisi();
                                while ($rd = mysqli_fetch_array($vd)):
                                ?>
                                    <option value="<?= $rd['id_devisi'] ?>">
                                        <?= htmlspecialchars($rd['nm_devisi']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Jabatan</label>
                        <div class="col-sm-8">
                            <input type="text" name="jabatan" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Jenis Kelamin</label>
                        <div class="col-sm-8">
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih</option>
                                <option value="Pria">Pria</option>
                                <option value="Wanita">Wanita</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                            <input type="text" name="alamat" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">No Telp</label>
                        <div class="col-sm-8">
                            <input type="tel" name="no_karyawan" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Foto</label>
                        <div class="col-sm-8">
                            <input type="file" name="foto_karyawan" class="form-control" accept="image/*" required>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
            type: 'POST', url: 'menu/admin/karyawan_detail.php',
            data: { id_parameter: $(this).data('id') },
            success: function (html) {
                $('#modalEditContent').html(html);
                $('#modalEdit').modal('show');
            },
            error: () => Swal.fire('Error', 'Gagal memuat data edit.', 'error')
        });
    });

    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id'), nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Karyawan?', text: `Data "${nama}" akan dihapus permanen!`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                type: 'POST', url: 'proses/admin/karyawan_hapus.php',
                data: { id },
                success: () => Swal.fire({ title: 'Berhasil!', text: `"${nama}" dihapus.`, icon: 'success', showConfirmButton: false, timer: 1500 }).then(() => location.reload()),
                error: () => Swal.fire('Error', 'Gagal menghapus data.', 'error')
            });
        });
    });
</script>