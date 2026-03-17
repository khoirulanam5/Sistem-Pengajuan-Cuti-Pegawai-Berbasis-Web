<?php
// Jangan require config & session_start di sini
// Sudah di-handle oleh index.php

// Redirect jika sudah login
if (isset($_SESSION['user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

// Ambil flash toast lalu hapus dari session
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengajuan Cuti</title>
    <link href="assets/img/logo.png" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body style="background-color: lightblue;">
<main>
    <div class="container">
        <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-body p-4">

                                <div class="text-center mb-3">
                                    <img src="assets/img/logo.png" width="70" height="70" alt="Logo">
                                    <h5 class="card-title pb-0 fs-4 mt-2">Pengajuan Cuti</h5>
                                    <p class="text-muted small">Pegawai Dinas Kesehatan Kabupaten Kudus</p>
                                </div>

                                <form action="proses/login.php" method="post" class="row g-3 needs-validation" novalidate>
                                    <div class="col-12">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" autocomplete="on" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" autocomplete="off" required>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="login" class="btn btn-primary w-100">
                                            <i class="bi bi-box-arrow-in-right"></i>&nbsp;Login
                                        </button>
                                    </div>
                                    <div class="col-12 text-center small">
                                        Belum punya akun?
                                        <a href="https://wa.me/6282323647641?text=Halo%20Admin%2C%20Saya%20Tidak%20Punya%20Akun" target="_blank">
                                            Hubungi Admin
                                        </a>
                                    </div>
                                </form>

                            </div>
                        </div>

                        <div class="credits text-center small text-muted">
                            Created by <a href="https://khoirulanam5.github.io/portofolio" target="_blank">Khoirul Anam</a> &nbsp;|&nbsp; 2023
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($toast): ?>
<script>
    const Toast = Swal.mixin({
        toast            : true,
        position         : 'top-end',
        showConfirmButton: false,
        timer            : 1500,
        timerProgressBar : true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    Toast.fire({
        icon : '<?= $toast['type'] ?>',
        title: '<?= $toast['title'] ?>',
        text : '<?= $toast['text'] ?>',
    })
    <?php if (isset($toast['redirect'])): ?>
    .then(() => { window.location = '<?= $toast['redirect'] ?>'; });
    <?php endif; ?>
</script>
<?php endif; ?>

</body>
</html>