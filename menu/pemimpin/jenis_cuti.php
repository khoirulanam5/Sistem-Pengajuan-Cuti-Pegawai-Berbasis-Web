<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Jenis Cuti</h5>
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
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>