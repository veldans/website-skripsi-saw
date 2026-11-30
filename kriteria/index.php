<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$query = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id_kriteria ASC");
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-list-check"></i> Data Kriteria</h5>
            <small>Kelola kriteria yang digunakan dalam perhitungan SAW</small>
        </div>
    </div>

    <div class="page-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <div>
                <h3>Daftar Kriteria</h3>
                <p class="page-subtitle">Kode kriteria dibuat otomatis (C1, C2, dst.)</p>
            </div>
            <a href="tambah.php" class="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Kriteria</a>
        </div>
        <hr class="page-divider">

        <div style="overflow-x:auto;">
            <table class="spk-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='5' style='padding:30px; color:var(--teks-muted);'>Belum ada data kriteria.</td></tr>";
                }
                while ($row = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($row['kode_kriteria']); ?></strong></td>
                    <td class="text-left"><?= htmlspecialchars($row['nama_kriteria']); ?></td>
                    <td>
                        <?php if (strtolower($row['atribut']) == 'benefit'): ?>
                            <span class="badge-benefit">Benefit</span>
                        <?php else: ?>
                            <span class="badge-cost">Cost</span>
                        <?php endif; ?>
                    </td>
                    <td style="display:flex; gap:6px; justify-content:center;">
                        <a href="edit.php?id=<?= $row['id_kriteria']; ?>" class="btn-edit"><i class="bi bi-pencil-fill"></i> Edit</a>
                        <a href="hapus.php?id=<?= $row['id_kriteria']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus kriteria ini?')"><i class="bi bi-trash-fill"></i> Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>