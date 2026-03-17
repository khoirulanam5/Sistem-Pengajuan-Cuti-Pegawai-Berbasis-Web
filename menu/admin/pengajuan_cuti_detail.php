<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
    echo '<div class="alert alert-danger m-3">Sesi tidak valid.</div>';
    exit;
}

$id   = mysqli_real_escape_string($con, $_POST['id_parameter'] ?? '');
$data = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_pengajuan_cuti WHERE id_pengajuan_cuti = '$id' LIMIT 1"
));

if (!$data) {
    echo '<div class="alert alert-danger m-3">Data tidak ditemukan.</div>';
    exit;
}
?>

<div class="modal-header bg-warning">
    <h5 class="modal-title">Validasi Pengajuan Cuti</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form action="proses/admin/pengajuan_cuti_validasi.php" method="POST">
    <div class="modal-body">

        <input type="hidden" name="id_pengajuan_cuti"
               value="<?= htmlspecialchars($data['id_pengajuan_cuti']) ?>">

        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Catatan Validasi Admin</label>
            <div class="col-sm-8">
                <input type="text" name="validasi_cuti" class="form-control"
                       placeholder="Tulis catatan..." autocomplete="off" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-4 col-form-label">Keputusan</label>
            <div class="col-sm-8">
                <select name="keputusan_validasi" class="form-select" required>
                    <option value="">Pilih Keputusan</option>
                    <option value="Diterima">Diterima</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
        </div>

    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Simpan Validasi</button>
    </div>
</form>