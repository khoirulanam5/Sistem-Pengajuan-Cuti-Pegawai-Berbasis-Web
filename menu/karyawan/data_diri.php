<?php
$id_user = (int) $_SESSION['user']['id_user'];

$data = mysqli_fetch_assoc(mysqli_query($con,
    "SELECT a.*, b.* FROM tb_user a
     JOIN tb_karyawan b ON a.id_user = b.id_user
     WHERE a.id_user = $id_user
     LIMIT 1"
));
?>

<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
<div class="card-body">

<h4 class="card-title mb-4">
    Hai <strong><?= htmlspecialchars($_SESSION['user']['nm_pengguna']) ?></strong>
</h4>

<form action="proses/karyawan/update_profile.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id_user" value="<?= $data['id_user'] ?>">
<input type="hidden" name="id_karyawan" value="<?= $data['id_karyawan'] ?>">
<input type="hidden" name="foto_old" value="<?= $data['foto_karyawan'] ?>">

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">Nama</label>
    <div class="col-sm-8">
        <input type="text" class="form-control" value="<?= htmlspecialchars($data['nm_karyawan']) ?>" readonly>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">NIS</label>
    <div class="col-sm-8">
        <input type="text" class="form-control" value="<?= htmlspecialchars($data['NIS']) ?>" readonly>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">No Telp</label>
    <div class="col-sm-8">
        <input type="text" name="no_karyawan" class="form-control"
               value="<?= htmlspecialchars($data['no_karyawan']) ?>">
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">Alamat</label>
    <div class="col-sm-8">
        <input type="text" name="alamat" class="form-control"
               value="<?= htmlspecialchars($data['alamat']) ?>">
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">Foto</label>
    <div class="col-sm-8">
        <?php if (!empty($data['foto_karyawan'])): ?>
            <img src="assets/img/foto_karyawan/<?= htmlspecialchars($data['foto_karyawan']) ?>"
                 class="img-thumbnail mb-2" style="max-height:80px;">
        <?php endif; ?>
        <input type="file" name="foto_karyawan" class="form-control">
    </div>
</div>

<hr>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">Username</label>
    <div class="col-sm-8">
        <input type="text" name="username" class="form-control"
               value="<?= htmlspecialchars($data['username']) ?>" required>
    </div>
</div>

<div class="row mb-3">
    <label class="col-sm-4 col-form-label">Password Baru</label>
    <div class="col-sm-8">
        <input type="password" name="password" class="form-control"
               placeholder="Kosongkan jika tidak diubah">
    </div>
</div>

<div class="text-center">
    <button type="submit" class="btn btn-success">
        Simpan Perubahan
    </button>
</div>

</form>

</div>
</div>
</div>
</div>