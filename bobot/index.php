<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

// Sinkronisasi Dinamis
$kriteria_query = mysqli_query($conn, "SELECT id_kriteria FROM kriteria");
while ($k = mysqli_fetch_assoc($kriteria_query)) {
    $id_k = intval($k['id_kriteria']);
    $cek_b = mysqli_query($conn, "SELECT * FROM bobot WHERE id_kriteria = $id_k");
    if (mysqli_num_rows($cek_b) == 0) {
        mysqli_query($conn, "INSERT INTO bobot (id_kriteria, bobot) VALUES ($id_k, 0)");
    }
}
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-bar-chart-fill"></i> Data Bobot Kriteria</h5>
            <small>Atur bobot kriteria (Total keseluruhan bobot wajib bernilai tepat 100%)</small>
        </div>
    </div>

    <div class="page-card">
        <h3>Kelola Bobot Kriteria</h3>
        <p class="page-subtitle">Pastikan jumlah total persentase bobot bernilai pas 100%</p>
        <hr class="page-divider">

        <div style="overflow-x:auto;">
            <table class="spk-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot (%)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $total_bobot = 0;
                $query = mysqli_query($conn, "SELECT bobot.*, kriteria.kode_kriteria, kriteria.nama_kriteria FROM bobot JOIN kriteria ON bobot.id_kriteria = kriteria.id_kriteria ORDER BY kriteria.id_kriteria ASC");
                while ($row = mysqli_fetch_assoc($query)) {
                    $total_bobot += $row['bobot'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($row['kode_kriteria']); ?></strong></td>
                    <td class="text-left"><?= htmlspecialchars($row['nama_kriteria']); ?></td>
                    <td><strong><?= number_format($row['bobot'], 2); ?>%</strong></td>
                    <td style="display:flex; justify-content:center;">
                        <a href="edit.php?id=<?= $row['id_kriteria']; ?>" class="btn-edit"><i class="bi bi-pencil-fill"></i> Edit Bobot</a>
                    </td>
                </tr>
                <?php } ?>

                <tr style="font-weight: bold; background: var(--bg-section);">
                    <td colspan="3" style="text-align: right; padding-right: 16px;">Total Bobot:</td>
                    <td class="<?= ($total_bobot == 100) ? 'bobot-valid' : 'bobot-invalid'; ?>" style="font-size:15px;">
                        <?= number_format($total_bobot, 2); ?>%
                    </td>
                    <td></td>
                </tr>
                </tbody>
            </table>
        </div>

        <?php if ($total_bobot != 100): ?>
            <div class="alert-warning-spk" style="margin-top:20px;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Peringatan:</strong> Total bobot saat ini bernilai <strong><?= number_format($total_bobot, 2); ?>%</strong> (belum 100%). Silakan sesuaikan nilai bobot kriteria.
            </div>
        <?php else: ?>
            <div class="alert-sukses" style="margin-top:20px;">
                <i class="bi bi-check-circle-fill"></i>
                <strong>Valid:</strong> Total bobot sudah tepat 100%. Siap digunakan untuk perhitungan SAW.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../layout/footer.php"; ?>