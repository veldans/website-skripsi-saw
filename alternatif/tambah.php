<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$qKode = mysqli_query($conn, "SELECT MAX(CAST(REPLACE(kode_alternatif,'A','') AS UNSIGNED)) AS kode_terakhir FROM alternatif");
$dKode = mysqli_fetch_assoc($qKode);
$nomorBaru = (int)$dKode['kode_terakhir'] + 1;
$kodeBaru  = "A" . $nomorBaru;
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-plus-circle-fill"></i> Tambah Alternatif</h5>
            <small>Tambah opsi alternatif harga jual baru</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Tambah Alternatif</h3>
        <p class="page-subtitle">Masukkan opsi alternatif harga jual (misal: Rp 15.000 / porsi)</p>
        <hr class="page-divider">

        <form action="simpan.php" method="post">
            <div class="form-group">
                <label>Kode Alternatif</label>
                <input type="text" value="<?= $kodeBaru; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Alternatif</label>
                <input type="text" name="nama_alternatif" placeholder="Contoh: Harga Rp 15.000" required>
            </div>

            <div class="form-group">
                <label>Deskripsi / Keterangan</label>
                <textarea name="deskripsi" placeholder="Keterangan alternatif harga..." required></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Alternatif</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>