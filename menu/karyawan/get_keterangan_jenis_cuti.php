<?php
session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) exit;

$id   = mysqli_real_escape_string($con, $_GET['id'] ?? '');
$data = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_jenis_cuti WHERE id_jenis_cuti = '$id' LIMIT 1"
));

if (!$data) exit;
?>

<label class="col-sm-4 col-form-label">Keterangan Jenis Cuti</label>
<div class="col-sm-8">
    <textarea name="keterangan" class="form-control" rows="3"
              readonly><?= htmlspecialchars($data['ket_jenis_cuti']) ?></textarea>
    <input type="hidden" name="max_cuti"          value="<?= htmlspecialchars($data['durasi_cuti_max']) ?>">
    <input type="hidden" name="status_jenis_cuti" value="<?= htmlspecialchars($data['status_jenis_cuti']) ?>">
</div>