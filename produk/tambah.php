<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$qKode = mysqli_query($conn, "SELECT MAX(CAST(REPLACE(kode_produk,'A','') AS UNSIGNED)) AS kode_terakhir FROM produk");
$dKode = mysqli_fetch_assoc($qKode);
$nomorBaru = (int)$dKode['kode_terakhir'] + 1;
$kodeBaru  = "A" . $nomorBaru;
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-plus-circle-fill"></i> Tambah Produk</h5>
            <small>Tambah data produk & HPP baru</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Tambah Produk</h3>
        <p class="page-subtitle">Masukkan rincian produk bakso dan biaya HPP</p>
        <hr class="page-divider">

        <form action="simpan.php" method="post">
            <div class="form-group">
                <label>Kode Produk</label>
                <input type="text" value="<?= $kodeBaru; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" placeholder="Contoh: Bakso Urat Super" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" placeholder="Tuliskan keterangan varian/ukuran produk..." required></textarea>
            </div>

            <div class="form-group">
                <label>HPP Produk (Rp)</label>
                <input type="number" name="hpp" placeholder="Contoh: 12000" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Produk</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>