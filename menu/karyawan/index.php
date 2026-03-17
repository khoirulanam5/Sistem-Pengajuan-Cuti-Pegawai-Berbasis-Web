<?php
if (!isset($_SESSION['user'])) {
    header('Location: ' . base_url('index.php'));
    exit;
}

$menu = $_GET['menu'] ?? '';

// Ambil foto karyawan untuk navbar
$id_user     = mysqli_real_escape_string($con, $_SESSION['user']['id_user']);
$data_profil = mysqli_fetch_array(mysqli_query($con,
    "SELECT foto_karyawan FROM tb_karyawan WHERE id_user = '$id_user' LIMIT 1"
));
$foto_profil = $data_profil['foto_karyawan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengajuan Cuti</title>
    <link href="assets/img/logo.png" rel="icon">
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
        <a href="?" class="logo d-flex align-items-center">
            <img src="assets/img/logo.png" alt="Logo">
            <span class="d-none d-lg-block">Pengajuan Cuti</span>
        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0"
                   href="#" data-bs-toggle="dropdown">
                    <?php if (!empty($foto_profil)): ?>
                        <img src="assets/img/foto_karyawan/<?= htmlspecialchars($foto_profil) ?>"
                             alt="Profil" class="rounded-circle">
                    <?php else: ?>
                        <img src="assets/img/user.png" alt="Profil" class="rounded-circle">
                    <?php endif; ?>
                    <span class="d-none d-md-block dropdown-toggle ps-2">
                        <?= htmlspecialchars($_SESSION['user']['nm_pengguna']) ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6 class="fw-bold"><?= htmlspecialchars($_SESSION['user']['nm_pengguna']) ?></h6>
                        <span><?= htmlspecialchars($_SESSION['user']['level']) ?></span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="?menu=data_diri">
                            <i class="bi bi-person"></i> Data Diri
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="proses/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</header>

<aside id="sidebar" class="sidebar">
    <?php include 'menu/karyawan/menu.php'; ?>
</aside>

<main id="main" class="main">
    <section class="section">
        <?php tampil_halaman_karyawan($menu); ?>
    </section>
</main>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/main.js"></script>

<?php if (!empty($_SESSION['toast'])): ?>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    });
    Toast.fire({
        icon : '<?= $_SESSION['toast']['type'] ?>',
        title: '<?= addslashes($_SESSION['toast']['title']) ?>',
        text : '<?= addslashes($_SESSION['toast']['text']) ?>',
    });
    <?php if (!empty($_SESSION['toast']['redirect'])): ?>
    .then(() => { window.location = '<?= $_SESSION['toast']['redirect'] ?>'; });
    <?php endif; ?>
    <?php unset($_SESSION['toast']); ?>
</script>
<?php endif; ?>

<script>
    $(document).ready(function () {
        $('table.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            }
        });
    });
</script>

</body>
</html>