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

    <?php $profil_children = ['data_diri']; ?>
    <li class="nav-item">
        <a class="nav-link <?= is_active($menu_aktif, $profil_children) ?>"
           data-bs-target="#nav-profil" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person-circle"></i>
            <span>Profil</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-profil" class="nav-content collapse <?= is_open($menu_aktif, $profil_children) ?>">
            <li>
                <a href="?menu=data_diri" class="<?= is_active($menu_aktif, 'data_diri') ?>">
                    <i class="bi bi-circle"></i><span>Data Diri</span>
                </a>
            </li>
        </ul>
    </li>

    <?php $cuti_children = ['pengajuan_cuti']; ?>
    <li class="nav-item">
        <a class="nav-link <?= is_active($menu_aktif, $cuti_children) ?>"
           data-bs-target="#nav-cuti" data-bs-toggle="collapse" href="#">
            <i class="bi bi-journal-text"></i>
            <span>Cuti</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="nav-cuti" class="nav-content collapse <?= is_open($menu_aktif, $cuti_children) ?>">
            <li>
                <a href="?menu=pengajuan_cuti" class="<?= is_active($menu_aktif, 'pengajuan_cuti') ?>">
                    <i class="bi bi-circle"></i><span>Pengajuan Cuti</span>
                </a>
            </li>
        </ul>
    </li>

</ul>