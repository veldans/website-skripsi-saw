<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $id_produk = intval($_POST['id_produk']);
    $id_alternatif = intval($_POST['id_alternatif']);

    if (isset($_POST['nilai']) && is_array($_POST['nilai'])) {
        foreach ($_POST['nilai'] as $id_kriteria => $nilai) {
            $id_kriteria = intval($id_kriteria);
            $nilai = floatval($nilai);

            $cek = mysqli_query($conn, "SELECT * FROM penilaian WHERE id_alternatif = $id_alternatif AND id_kriteria = $id_kriteria");
            if (mysqli_num_rows($cek) > 0) {
                mysqli_query($conn, "UPDATE penilaian SET nilai = $nilai WHERE id_alternatif = $id_alternatif AND id_kriteria = $id_kriteria");
            } else {
                mysqli_query($conn, "INSERT INTO penilaian (id_alternatif, id_kriteria, nilai) VALUES ($id_alternatif, $id_kriteria, $nilai)");
            }
        }
    }

    $_SESSION['pesan_sukses'] = "Data Penilaian Berhasil Disimpan!";
    header("Location: index.php");
    exit();
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-plus-circle-fill"></i> Tambah Data Penilaian</h5>
            <small>Input nilai kriteria per alternatif</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 650px;">
        <h3>Form Input Penilaian</h3>
        <p class="page-subtitle">Pilih alternatif harga dan masukkan nilai untuk tiap parameter kriteria</p>
        <hr class="page-divider">

        <form action="" method="POST">
            <div class="form-group">
                <label>Pilih Produk Bakso</label>
                <select name="id_produk" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    $produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk ASC");
                    while ($p = mysqli_fetch_array($produk)) {
                        $nama_produk = isset($p['nama_produk']) ? $p['nama_produk'] : $p['nama'];
                        echo "<option value='".$p['id_produk']."'>".htmlspecialchars($nama_produk)."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Alternatif (Harga Jual)</label>
                <select name="id_alternatif" required>
                    <option value="">-- Pilih Alternatif Harga --</option>
                    <?php
                    $alternatif = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id_alternatif ASC");
                    while ($a = mysqli_fetch_array($alternatif)) {
                        $nama_alt = isset($a['nama_alternatif']) ? $a['nama_alternatif'] : $a['nama'];
                        echo "<option value='".$a['id_alternatif']."'>".htmlspecialchars($a['kode_alternatif'])." - ".htmlspecialchars($nama_alt)."</option>";
                    }
                    ?>
                </select>
            </div>

            <hr class="page-divider">
            <h4 style="font-size:15px; margin-bottom:14px;">Nilai Kriteria:</h4>

            <?php
            $kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
            while ($k = mysqli_fetch_array($kriteria)) {
                $nama_krit = isset($k['nama_kriteria']) ? $k['nama_kriteria'] : $k['nama'];
            ?>
                <div class="form-group">
                    <label><b><?= htmlspecialchars($k['kode_kriteria']) ?></b> — <?= htmlspecialchars($nama_krit) ?></label>
                    <input type="number" step="any" name="nilai[<?= $k['id_kriteria'] ?>]" placeholder="Masukkan nilai" required>
                </div>
            <?php } ?>

            <div class="form-actions">
                <button type="submit" name="simpan" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Data</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>