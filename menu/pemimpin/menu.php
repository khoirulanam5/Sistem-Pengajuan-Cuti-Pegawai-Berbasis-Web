<?php
$menu_aktif = $_GET['menu'] ?? '';

if (!function_exists('is_active')) {
    function is_active(string $menu, string|array $target): string
    {
        return (is_array($target) ? in_array($menu, $target) : $menu === $target)
            ? 'active' : 'collapsed';
    }
}

if (!function_exists('is_open')) {
    function is_open(string $menu, array $children): string
    {
        return in_array($menu, $children) ? 'show' : '';
    }
}
?>

<ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
        <a class="nav-link <?= $menu_aktif === '' ? '' : 'collapsed' ?>" href="?">
            <i class="bi bi-grid"></i>
            <span>Halaman Utama</span>
        </a>
    </li>

    <?php $data_children = ['pengguna_sistem', 'devisi', 'jenis_cuti', 'karyawan']; ?>
    <li class="nav-item">
        <a class="nav-link <?= is_active($menu_aktif, $data_children) ?>"
           data-bs-target="#nav-data" data-bs-toggle="collapse" href="#">
            <i class="bi bi-database"></i>
            <span>Data Master</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-data" class="nav-content collapse <?= is_open($menu_aktif, $data_children) ?>">
            <li>
                <a href="?menu=pengguna_sistem" class="<?= is_active($menu_aktif, 'pengguna_sistem') ?>">
                    <i class="bi bi-circle"></i><span>Pengguna Sistem</span>
                </a>
            </li>
            <li>
                <a href="?menu=devisi" class="<?= is_active($menu_aktif, 'devisi') ?>">
                    <i class="bi bi-circle"></i><span>Divisi Pekerjaan</span>
                </a>
            </li>
            <li>
                <a href="?menu=jenis_cuti" class="<?= is_active($menu_aktif, 'jenis_cuti') ?>">
                    <i class="bi bi-circle"></i><span>Jenis Cuti</span>
                </a>
            </li>
            <li>
                <a href="?menu=karyawan" class="<?= is_active($menu_aktif, 'karyawan') ?>">
                    <i class="bi bi-circle"></i><span>Karyawan</span>
                </a>
            </li>
        </ul>
    </li>

    <?php $validasi_children = ['pengajuan_cuti']; ?>
    <li class="nav-item">
        <a class="nav-link <?= is_active($menu_aktif, $validasi_children) ?>"
           data-bs-target="#nav-validasi" data-bs-toggle="collapse" href="#">
            <i class="bi bi-journal-text"></i>
            <span>Validasi</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-validasi" class="nav-content collapse <?= is_open($menu_aktif, $validasi_children) ?>">
            <li>
                <a href="?menu=pengajuan_cuti" class="<?= is_active($menu_aktif, 'pengajuan_cuti') ?>">
                    <i class="bi bi-circle"></i><span>Pengajuan Cuti</span>
                </a>
            </li>
        </ul>
    </li>

    <?php $laporan_children = ['laporan', 'laporan_cuti_karyawan']; ?>
    <li class="nav-item">
        <a class="nav-link <?= is_active($menu_aktif, $laporan_children) ?>"
           data-bs-target="#nav-laporan" data-bs-toggle="collapse" href="#">
            <i class="bi bi-bar-chart"></i>
            <span>Laporan Data</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-laporan" class="nav-content collapse <?= is_open($menu_aktif, $laporan_children) ?>">
            <li>
                <a href="?menu=laporan" class="<?= is_active($menu_aktif, 'laporan') ?>">
                    <i class="bi bi-circle"></i><span>Laporan Pengajuan Cuti</span>
                </a>
            </li>
            <li>
                <a href="?menu=laporan_cuti_karyawan" class="<?= is_active($menu_aktif, 'laporan_cuti_karyawan') ?>">
                    <i class="bi bi-circle"></i><span>Laporan Total Cuti</span>
                </a>
            </li>
        </ul>
    </li>

</ul>