<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$query = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY CAST(SUBSTRING(kode_alternatif,2) AS UNSIGNED) ASC");
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-cash-stack"></i> Data Alternatif Harga</h5>
            <small>Kelola pilihan alternatif harga jual yang dievaluasi dalam metode SAW</small>
        </div>
    </div>

    <div class="page-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <div>
                <h3>Daftar Alternatif Harga</h3>
                <p class="page-subtitle">Alternatif penetapan harga yang diuji untuk masing-masing produk</p>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="tambah.php" class="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Alternatif</a>
                <a href="restore.php" class="btn-info"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan Alternatif</a>
            </div>
        </div>
        <hr class="page-divider">

        <div style="overflow-x:auto;">
            <table class="spk-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Alternatif</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($query) == 0) {
                    echo "<tr><td colspan='5' style='padding:30px; color:var(--teks-muted);'>Belum ada data alternatif.</td></tr>";
                }
                while ($row = mysqli_fetch_assoc($query)):
                    $kode = !empty($row['kode_alternatif']) ? $row['kode_alternatif'] : 'A' . $row['id_alternatif'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($kode); ?></strong></td>
                    <td class="text-left"><?= htmlspecialchars($row['nama_alternatif']); ?></td>
                    <td class="text-left"><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td style="display:flex; gap:6px; justify-content:center;">
                        <a href="edit.php?id=<?= $row['id_alternatif']; ?>" class="btn-edit"><i class="bi bi-pencil-fill"></i> Edit</a>
                        <a href="hapus.php?id=<?= $row['id_alternatif']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus alternatif ini?');"><i class="bi bi-trash-fill"></i> Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>