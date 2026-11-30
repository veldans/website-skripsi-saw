<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

$result = mysqli_query($conn, "SELECT * FROM kriteria WHERE id_kriteria = $id");
$d = mysqli_fetch_assoc($result);

if (!$d) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama_kriteria = mysqli_real_escape_string($conn, trim($_POST['nama_kriteria']));
    $atribut_baru  = mysqli_real_escape_string($conn, $_POST['atribut']);
    $atribut_lama  = $d['atribut'];
    $kode_kriteria = $d['kode_kriteria'];

    if ($atribut_baru != $atribut_lama) {
        $prefix = ($atribut_baru == 'cost') ? 'C' : 'B';
        $q_code = mysqli_query($conn, "SELECT MAX(kode_kriteria) as max_code FROM kriteria WHERE kode_kriteria LIKE '$prefix%' AND id_kriteria != $id");
        $d_code = mysqli_fetch_assoc($q_code);
        if ($d_code['max_code']) {
            $kode_kriteria = $prefix . ((int)substr($d_code['max_code'], 1) + 1);
        } else {
            $kode_kriteria = $prefix . "1";
        }
    }

    $upd = mysqli_query($conn, "UPDATE kriteria SET kode_kriteria='$kode_kriteria', nama_kriteria='$nama_kriteria', atribut='$atribut_baru' WHERE id_kriteria=$id");

    if ($upd) {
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
            <h5><i class="bi bi-pencil-fill"></i> Edit Kriteria</h5>
            <small>Ubah data kriteria yang sudah ada</small>
        </div>
        <a href="index.php" class="btn-batal"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="page-card" style="max-width: 600px;">
        <h3>Form Edit Kriteria</h3>
        <p class="page-subtitle">Mengubah atribut akan otomatis menyesuaikan kode kriteria</p>
        <hr class="page-divider">

        <?php if (isset($error)): ?>
        <div class="alert-gagal"><i class="bi bi-x-circle-fill"></i> Gagal menyimpan: <?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Kode Kriteria Saat Ini</label>
                <input type="text" value="<?= htmlspecialchars($d['kode_kriteria']); ?>" disabled>
                <span class="field-hint">Kode otomatis berubah jika atribut diubah.</span>
            </div>

            <div class="form-group">
                <label>Nama Kriteria</label>
                <input type="text" name="nama_kriteria" value="<?= htmlspecialchars($d['nama_kriteria']); ?>" required>
            </div>

            <div class="form-group">
                <label>Atribut</label>
                <select name="atribut" required>
                    <option value="cost"    <?= ($d['atribut']=='cost')    ? 'selected' : ''; ?>>Cost (semakin kecil semakin baik)</option>
                    <option value="benefit" <?= ($d['atribut']=='benefit') ? 'selected' : ''; ?>>Benefit (semakin besar semakin baik)</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-simpan"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                <a href="index.php" class="btn-batal"><i class="bi bi-x-lg"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../layout/footer.php"; ?>