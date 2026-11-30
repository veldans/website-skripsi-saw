<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

if (isset($_POST['update'])) {
    $nilai_bobot = (float)$_POST['bobot'];
    $update = mysqli_query($conn, "UPDATE bobot SET bobot = $nilai_bobot WHERE id_kriteria = $id");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $err = mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT bobot.*, kriteria.kode_kriteria, kriteria.nama_kriteria FROM bobot JOIN kriteria ON bobot.id_kriteria = kriteria.id_kriteria WHERE bobot.id_kriteria = $id");
$d = mysqli_fetch_assoc($result);

if (!$d) {
    header("Location: index.php");
    exit;
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-pencil-fill"></i> Edit Bobot Kriteria</h5>
            <small>Atur persentase bobot kriteria</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Edit Bobot</h3>
        <p class="page-subtitle">Masukkan nilai persentase bobot (misal: 25 untuk 25%)</p>
        <hr class="page-divider">

        <?php if (isset($err)): ?>
        <div class="alert-gagal"><i class="bi bi-x-circle-fill"></i> Gagal menyimpan: <?= $err; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Kode Kriteria</label>
                <input type="text" value="<?= htmlspecialchars($d['kode_kriteria']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Kriteria</label>
                <input type="text" value="<?= htmlspecialchars($d['nama_kriteria']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nilai Bobot (%)</label>
                <input type="number" step="0.01" name="bobot" value="<?= $d['bobot']; ?>" placeholder="Contoh: 25" required>
                <span class="field-hint">Masukkan nilai angka persentase.</span>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Bobot</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>