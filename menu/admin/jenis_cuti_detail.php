<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
    echo '<div class="alert alert-danger m-3">Sesi tidak valid.</div>';
    exit;
}

$id   = mysqli_real_escape_string($con, $_POST['id_parameter'] ?? '');
$data = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_jenis_cuti WHERE id_jenis_cuti = '$id' LIMIT 1"
));

if (!$data) {
    echo '<div class="alert alert-danger m-3">Data tidak ditemukan.</div>';
    exit;
}

if (!function_exists('sel')) {
    function sel(string $value, string $current): string
    {
        return $value === $current ? 'selected' : '';
    }
}
?>

<div class="modal-header bg-warning">
    <h5 class="modal-title">Edit Data Jenis Cuti</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="proses/admin/jenis_cuti_edit.php" method="POST">
    <div class="modal-body">
        <input type="hidden" name="id_jenis_cuti" value="<?= htmlspecialchars($data['id_jenis_cuti']) ?>">
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Nama Jenis Cuti</label>
            <div class="col-sm-8">
                <input type="text" name="nm_jenis_cuti" class="form-control"
                       value="<?= htmlspecialchars($data['nm_jenis_cuti']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Durasi Maksimal</label>
            <div class="col-sm-8">
                <input type="number" name="durasi_cuti_max" class="form-control" min="1"
                       value="<?= htmlspecialchars($data['durasi_cuti_max']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Keterangan</label>
            <div class="col-sm-8">
                <input type="text" name="ket_jenis_cuti" class="form-control"
                       value="<?= htmlspecialchars($data['ket_jenis_cuti']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Status Cuti</label>
            <div class="col-sm-8">
                <select name="status_jenis_cuti" class="form-select" required>
                    <option value="Normatif"     <?= sel('Normatif',     $data['status_jenis_cuti']) ?>>Normatif</option>
                    <option value="Non Normatif" <?= sel('Non Normatif', $data['status_jenis_cuti']) ?>>Non Normatif</option>
                </select>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Data</button>
    </div>
</form>