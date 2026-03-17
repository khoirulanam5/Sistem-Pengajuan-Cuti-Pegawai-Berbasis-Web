<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../functions/lib_function.php';

if (!isset($_SESSION['user'])) {
    echo '<div class="alert alert-danger m-3">Sesi tidak valid.</div>';
    exit;
}

$id   = mysqli_real_escape_string($con, $_POST['id_parameter'] ?? '');
$data = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_karyawan WHERE id_karyawan = '$id' LIMIT 1"
));

if (!$data) {
    echo '<div class="alert alert-danger m-3">Data tidak ditemukan.</div>';
    exit;
}

if (!function_exists('selected_val')) {
    function selected_val(string $value, string $current): string
    {
        return $value === $current ? 'selected' : '';
    }
}
?>

<div class="modal-header bg-warning">
    <h5 class="modal-title">Edit Data Karyawan</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="proses/admin/karyawan_edit.php" method="POST" enctype="multipart/form-data">
    <div class="modal-body">

        <input type="hidden" name="id_karyawan" value="<?= htmlspecialchars($data['id_karyawan']) ?>">

        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Nama Karyawan</label>
            <div class="col-sm-8">
                <input type="text" name="nm_karyawan" class="form-control"
                       value="<?= htmlspecialchars($data['nm_karyawan']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">NIS</label>
            <div class="col-sm-8">
                <input type="text" name="NIS" class="form-control"
                       value="<?= htmlspecialchars($data['NIS']) ?>" required>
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
                        <option value="<?= $rd['id_devisi'] ?>"
                            <?= selected_val((string)$rd['id_devisi'], (string)$data['id_devisi']) ?>>
                            <?= htmlspecialchars($rd['nm_devisi']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Jabatan</label>
            <div class="col-sm-8">
                <input type="text" name="jabatan" class="form-control"
                       value="<?= htmlspecialchars($data['jabatan']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-8">
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Pria"   <?= selected_val('Pria',   $data['jenis_kelamin']) ?>>Pria</option>
                    <option value="Wanita" <?= selected_val('Wanita', $data['jenis_kelamin']) ?>>Wanita</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Alamat</label>
            <div class="col-sm-8">
                <input type="text" name="alamat" class="form-control"
                       value="<?= htmlspecialchars($data['alamat']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">No Telp</label>
            <div class="col-sm-8">
                <input type="tel" name="no_karyawan" class="form-control"
                       value="<?= htmlspecialchars($data['no_karyawan']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Foto Karyawan</label>
            <div class="col-sm-8">
                <?php if (!empty($data['foto_karyawan'])): ?>
                    <img src="assets/img/foto_karyawan/<?= htmlspecialchars($data['foto_karyawan']) ?>"
                         class="img-thumbnail mb-2" style="max-height:80px;">
                <?php endif; ?>
                <input type="file" name="foto_karyawan" class="form-control" accept="image/*">
                <input type="hidden" name="foto_old" value="<?= htmlspecialchars($data['foto_karyawan']) ?>">
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Data</button>
    </div>
</form>