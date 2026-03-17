<?php
// $con tersedia dari global scope
$id_user = mysqli_real_escape_string($con, $_SESSION['user']['id_user']);
$data    = mysqli_fetch_array(mysqli_query($con,
    "SELECT * FROM tb_user WHERE id_user = '$id_user' LIMIT 1"
));
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-4">
                    Hai <strong><?= htmlspecialchars($_SESSION['user']['nm_pengguna']) ?></strong>,
                    silakan kelola akun Anda di sini!
                </h4>

                <form action="proses/update_profile.php" method="POST">
                    <input type="hidden" name="id_user" value="<?= htmlspecialchars($data['id_user']) ?>">

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Nama Pengguna</label>
                        <div class="col-sm-8">
                            <input type="text" name="nm_pengguna" class="form-control" autocomplete="off"
                                   value="<?= htmlspecialchars($data['nm_pengguna']) ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                            <input type="text" name="username" class="form-control" autocomplete="off"
                                   value="<?= htmlspecialchars($data['username']) ?>" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-4 col-form-label">Password Baru</label>
                        <div class="col-sm-8">
                            <input type="password" name="password" class="form-control" autocomplete="off"
                                   placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>