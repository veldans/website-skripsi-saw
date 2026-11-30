<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk ASC");
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-box-seam"></i> Data Produk & HPP</h5>
            <small>Kelola daftar produk dan Harga Pokok Penjualan (HPP)</small>
        </div>
    </div>

    <div class="page-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <div>
                <h3>Daftar Produk</h3>
                <p class="page-subtitle">Produk yang akan dihitung penetapan harga jualnya</p>
            </div>
            <a href="tambah.php" class="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
        </div>
        <hr class="page-divider">

        <div style="overflow-x:auto;">
            <table class="spk-table">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>HPP Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($data) == 0) {
                    echo "<tr><td colspan='6' style='padding:30px; color:var(--teks-muted);'>Belum ada data produk.</td></tr>";
                }
                while ($row = mysqli_fetch_assoc($data)):
                    $kode = htmlspecialchars($row['kode_produk']);
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $kode; ?></strong></td>
                    <td class="text-left"><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td class="text-left"><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td><strong>Rp <?= number_format($row['hpp'], 0, ',', '.'); ?></strong></td>
                    <td style="display:flex; gap:6px; justify-content:center;">
                        <a href="edit.php?id=<?= $row['id_produk']; ?>" class="btn-edit"><i class="bi bi-pencil-fill"></i> Edit</a>
                        <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus produk ini?')"><i class="bi bi-trash-fill"></i> Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>