<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
    echo '<div class="alert alert-danger m-3">Sesi tidak valid.</div>';
    exit;
}

$id   = mysqli_real_escape_string($con, $_POST['id_parameter'] ?? '');
$data = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_devisi WHERE id_devisi = '$id' LIMIT 1"
));

if (!$data) {
    echo '<div class="alert alert-danger m-3">Data tidak ditemukan.</div>';
    exit;
}
?>

<div class="modal-header bg-warning">
    <h5 class="modal-title">Edit Data Divisi</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="proses/admin/devisi_edit.php" method="POST">
    <div class="modal-body">
        <input type="hidden" name="id_devisi" value="<?= htmlspecialchars($data['id_devisi']) ?>">
        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Nama Divisi</label>
            <div class="col-sm-8">
                <input type="text" name="nm_devisi" class="form-control"
                       value="<?= htmlspecialchars($data['nm_devisi']) ?>" required>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Data</button>
    </div>
</form>