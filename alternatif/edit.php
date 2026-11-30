<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

if (isset($_POST['update'])) {
    $nama_alternatif = mysqli_real_escape_string($conn, trim($_POST['nama_alternatif']));
    $deskripsi       = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    $update = mysqli_query($conn, "UPDATE alternatif SET nama_alternatif = '$nama_alternatif', deskripsi = '$deskripsi' WHERE id_alternatif = $id");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $err = mysqli_error($conn);
    }
}

$data = mysqli_query($conn, "SELECT * FROM alternatif WHERE id_alternatif = $id");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    header("Location: index.php");
    exit;
}

$kode_tampil = !empty($row['kode_alternatif']) ? $row['kode_alternatif'] : 'A' . $row['id_alternatif'];

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-pencil-fill"></i> Edit Alternatif</h5>
            <small>Ubah data opsi alternatif harga</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Edit Alternatif</h3>
        <p class="page-subtitle">Ubah rincian alternatif harga</p>
        <hr class="page-divider">

        <?php if (isset($err)): ?>
        <div class="alert-gagal"><i class="bi bi-x-circle-fill"></i> Gagal menyimpan: <?= $err; ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Kode Alternatif</label>
                <input type="text" value="<?= htmlspecialchars($kode_tampil); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Alternatif</label>
                <input type="text" name="nama_alternatif" value="<?= htmlspecialchars($row['nama_alternatif']); ?>" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>