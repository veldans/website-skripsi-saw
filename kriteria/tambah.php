<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_kriteria = mysqli_real_escape_string($conn, trim($_POST['nama_kriteria']));
    $atribut       = mysqli_real_escape_string($conn, $_POST['atribut']);

    $query_code = mysqli_query($conn, "SELECT MAX(CAST(REPLACE(kode_kriteria,'C','') AS UNSIGNED)) AS nomor_terakhir FROM kriteria");
    $data_code  = mysqli_fetch_assoc($query_code);
    $kode_kriteria = "C" . ((int)$data_code['nomor_terakhir'] + 1);

    $q = mysqli_query($conn, "INSERT INTO kriteria (kode_kriteria, nama_kriteria, atribut) VALUES ('$kode_kriteria','$nama_kriteria','$atribut')");

    if ($q) {
        $id_kriteria = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO bobot (id_kriteria, bobot) VALUES ('$id_kriteria','0')");
        header("Location: index.php");
        exit;
    } else {
        $error = mysqli_error($conn);
    }
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-plus-circle-fill"></i> Tambah Kriteria</h5>
            <small>Tambah kriteria baru untuk perhitungan SAW</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Tambah Kriteria</h3>
        <p class="page-subtitle">Kode kriteria akan dibuat otomatis (C1, C2, C3, dst.)</p>
        <hr class="page-divider">

        <?php if (isset($error)): ?>
        <div class="alert-gagal"><i class="bi bi-x-circle-fill"></i> Gagal menyimpan: <?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Kriteria</label>
                <input type="text" name="nama_kriteria" placeholder="Contoh: Daya Beli Konsumen" required>
            </div>

            <div class="form-group">
                <label>Atribut</label>
                <select name="atribut" required>
                    <option value="">-- Pilih Atribut --</option>
                    <option value="cost">Cost (semakin kecil semakin baik)</option>
                    <option value="benefit">Benefit (semakin besar semakin baik)</option>
                </select>
                <span class="field-hint">Kode akan otomatis: C1, C2, C3, dst.</span>
            </div>

            <div class="form-actions">
                <button type="submit" name="simpan" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Kriteria</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>