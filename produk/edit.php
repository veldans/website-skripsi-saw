<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

if (isset($_POST['update'])) {
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $hpp         = (double)$_POST['hpp'];

    mysqli_query($conn, "UPDATE produk SET nama_produk = '$nama_produk', deskripsi = '$deskripsi', hpp = '$hpp' WHERE id_produk = $id");
    mysqli_query($conn, "UPDATE alternatif SET nama_alternatif = '$nama_produk', deskripsi = '$deskripsi' WHERE id_produk = $id");

    header("Location: index.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    header("Location: index.php");
    exit;
}

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-pencil-fill"></i> Edit Produk</h5>
            <small>Ubah data produk & HPP</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Edit Produk</h3>
        <p class="page-subtitle">Perubahan nama & deskripsi juga akan menyelaraskan data alternatif</p>
        <hr class="page-divider">

        <form method="post">
            <div class="form-group">
                <label>Kode Produk</label>
                <input type="text" value="<?= htmlspecialchars($row['kode_produk']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="<?= htmlspecialchars($row['nama_produk']); ?>" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
            </div>

            <div class="form-group">
                <label>HPP Produk (Rp)</label>
                <input type="number" name="hpp" value="<?= $row['hpp']; ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>