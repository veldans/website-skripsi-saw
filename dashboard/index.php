<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

// BUG FIX: hapus query $ranking yang duplikat dengan $alternatif
$q_produk    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"));
$q_kriteria  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kriteria"));
$q_alternatif= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM alternatif"));
$q_penilaian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM penilaian"));
?>

<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <h5><i class="bi bi-speedometer2"></i> Dashboard</h5>
            <small>Sistem Pendukung Keputusan Harga Jual — Metode SAW</small>
        </div>
        <span class="badge-admin"><i class="bi bi-person-fill"></i> <?= htmlspecialchars($_SESSION['username']); ?></span>
    </div>

    <!-- SELAMAT DATANG -->
    <div class="page-card" style="background: linear-gradient(135deg, #C0392B, #E74C3C); color: white; border: none;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <h2 style="color:white; font-size:22px; margin-bottom:6px;">
                    Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> 👋
                </h2>
                <p style="color:rgba(255,255,255,0.85); margin:0; font-size:14px;">
                    Sistem Pendukung Keputusan Penentuan Harga Jual Produk Bakso menggunakan metode
                    <strong>Simple Additive Weighting (SAW)</strong>
                </p>
            </div>
            <i class="bi bi-shop-window" style="font-size:48px; color:rgba(255,255,255,0.25);"></i>
        </div>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-merah">
                <span class="stat-icon"><i class="bi bi-box-seam-fill"></i></span>
                <div class="stat-number"><?= $q_produk['total']; ?></div>
                <div class="stat-label">Total Produk</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-kuning">
                <span class="stat-icon"><i class="bi bi-list-check"></i></span>
                <div class="stat-number"><?= $q_kriteria['total']; ?></div>
                <div class="stat-label">Total Kriteria</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-hijau">
                <span class="stat-icon"><i class="bi bi-cash-stack"></i></span>
                <div class="stat-number"><?= $q_alternatif['total']; ?></div>
                <div class="stat-label">Total Alternatif</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card stat-gelap">
                <span class="stat-icon"><i class="bi bi-pencil-square"></i></span>
                <div class="stat-number"><?= $q_penilaian['total']; ?></div>
                <div class="stat-label">Data Penilaian</div>
            </div>
        </div>
    </div>

    <!-- TENTANG UMKM -->
    <div class="page-card">
        <h3 style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
            <i class="bi bi-info-circle-fill" style="color: var(--merah-utama);"></i>
            Tentang UMKM Bakso Onny
        </h3>
        <p class="page-subtitle">Informasi singkat mengenai usaha ini</p>
        <hr class="page-divider">
        <p style="color: var(--teks-muted); line-height:1.8;">
            <strong style="color:var(--teks-utama);">UMKM Bakso Onny</strong> merupakan usaha kuliner yang bergerak dalam penjualan
            produk bakso dengan berbagai variasi menu. Permasalahan yang dihadapi adalah menentukan harga jual
            yang sesuai dengan kondisi biaya produksi, permintaan pasar, keuntungan yang diharapkan, dan daya beli konsumen.
        </p>
        <p style="color: var(--teks-muted); line-height:1.8; margin-top: 10px;">
            Website ini dibangun sebagai <strong style="color:var(--teks-utama);">Sistem Pendukung Keputusan</strong>
            menggunakan metode <strong style="color:var(--merah-utama);">Simple Additive Weighting (SAW)</strong>
            untuk membantu menentukan harga jual terbaik secara objektif dan terstruktur.
        </p>

        <!-- Quick links -->
        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:20px; padding-top:18px; border-top:1px solid var(--border);">
            <a href="../saw/index.php" class="btn-tambah"><i class="bi bi-calculator-fill"></i> Hitung SAW</a>
            <a href="../laporan/index.php" class="btn-info"><i class="bi bi-file-earmark-text-fill"></i> Lihat Laporan</a>
            <a href="../penilaian/index.php" class="btn-edit"><i class="bi bi-pencil-square"></i> Input Penilaian</a>
        </div>
    </div>

</div>

<?php include "../layout/footer.php"; ?>