<?php
// Deteksi halaman aktif untuk active state sidebar
$current = basename($_SERVER['PHP_SELF']);
$dir = basename(dirname($_SERVER['PHP_SELF']));

function isActive($dirs) {
    global $dir;
    return in_array($dir, (array)$dirs) ? 'active' : '';
}
?>

<div class="sidebar">

    <div class="logo">
        <i class="bi bi-shop-window"></i>
        <div class="logo-title">SPK BAKSO</div>
        <div class="logo-sub">UMKM Bakso Onny</div>
    </div>

    <div class="sidebar-section">Menu Utama</div>

    <a href="../dashboard/index.php" class="<?= isActive('dashboard'); ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="sidebar-section">Data Master</div>

    <a href="../produk/index.php" class="<?= isActive('produk'); ?>">
        <i class="bi bi-box-seam"></i> Produk & HPP
    </a>

    <a href="../kriteria/index.php" class="<?= isActive('kriteria'); ?>">
        <i class="bi bi-list-check"></i> Kriteria
    </a>

    <a href="../bobot/index.php" class="<?= isActive('bobot'); ?>">
        <i class="bi bi-bar-chart-fill"></i> Bobot Kriteria
    </a>

    <a href="../alternatif/index.php" class="<?= isActive('alternatif'); ?>">
        <i class="bi bi-cash-stack"></i> Alternatif Harga
    </a>

    <a href="../penilaian/index.php" class="<?= isActive('penilaian'); ?>">
        <i class="bi bi-pencil-square"></i> Penilaian
    </a>

    <div class="sidebar-section">Perhitungan SAW</div>

    <a href="../saw/index.php" class="<?= isActive('saw'); ?>">
        <i class="bi bi-calculator-fill"></i> Perhitungan SAW
    </a>

    <a href="../saw/harga_jual.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'harga_jual.php') ? 'active' : ''; ?>">
        <i class="bi bi-currency-dollar"></i> Perkiraan Harga Jual
    </a>

    <a href="../laporan/index.php" class="<?= isActive('laporan'); ?>">
        <i class="bi bi-file-earmark-text-fill"></i> Laporan & Cetak
    </a>

    <div class="sidebar-section">Akun</div>

    <a href="../auth/logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

</div>