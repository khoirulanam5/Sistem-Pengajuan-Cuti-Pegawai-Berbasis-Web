<?php // $con tersedia dari global scope ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="row align-items-center my-3">
                    <div class="col-sm-6">
                        <h5 class="fw-bold mb-0">Data Divisi Kerja</h5>
                    </div>
                </div>

                <table id="tableDivisi" class="table table-striped datatable w-100">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Divisi</th>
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
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>