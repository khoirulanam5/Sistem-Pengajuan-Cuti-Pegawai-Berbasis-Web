<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Pengguna Sistem</h5>
                    </div>
                    <div class="col-sm-6 text-end">
                        <button type="button" class="btn btn-primary"
                            data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </button>
                    </div>
                </div>

                <table id="tablePengguna" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no   = 1;
                    $view = list_pengguna_sistem();
                    while ($row = mysqli_fetch_array($view)):
                    ?>
                        <tr class="text-center">
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nm_pengguna']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($row['level'] ?? 'admin') ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-danger btn-sm btn-hapus-user"
                                    data-id="<?= $row['id_user'] ?>"
                                    data-nama="<?= htmlspecialchars($row['nm_pengguna']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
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
                <h5 class="modal-title fw-bold">Tambah Pengguna Sistem</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses/pemimpin/pengguna_tambah.php" method="POST">
                <div class="modal-body">

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Pengguna</label>
                        <div class="col-sm-8">
                            <input type="text" name="nm_pengguna" class="form-control"
                                   autocomplete="off" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                            <input type="text" name="username" class="form-control"
                                   autocomplete="off" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                            <input type="password" name="password" class="form-control"
                                   autocomplete="off" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Level</label>
                        <div class="col-sm-8">
                            <select name="level" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="karyawan">Karyawan</option>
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

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).on('click', '.btn-hapus-user', function () {
        const id = $(this).data('id'), nama = $(this).data('nama');
        Swal.fire({
            title: 'Hapus Pengguna?',
            text: `Akun "${nama}" akan dihapus secara permanen!`,
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
        }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                type: 'POST', url: 'proses/pemimpin/pengguna_hapus.php', data: { id },
                success: () => Swal.fire({ title: 'Berhasil!', text: `"${nama}" telah dihapus.`, icon: 'success', showConfirmButton: false, timer: 1500 }).then(() => location.reload()),
                error: () => Swal.fire('Error', 'Gagal menghapus data.', 'error')
            });
        });
    });
</script>