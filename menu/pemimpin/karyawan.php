<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Karyawan</h5>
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
                                     class="rounded" style="width:50px;height:50px;object-fit:cover;">
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>