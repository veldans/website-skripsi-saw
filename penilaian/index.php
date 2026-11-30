<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

// PROSES SIMPAN / UPDATE PENILAIAN
if (isset($_POST['update_penilaian'])) {
    if (isset($_POST['nilai']) && is_array($_POST['nilai'])) {
        foreach ($_POST['nilai'] as $id_alt => $kriteria_arr) {
            foreach ($kriteria_arr as $id_crit => $nilai_val) {
                $id_alt = intval($id_alt);
                $id_crit = intval($id_crit);
                $nilai_val = ($nilai_val === '') ? 0 : floatval($nilai_val);

                $cek = mysqli_query($conn, "SELECT * FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_crit");
                if (mysqli_num_rows($cek) > 0) {
                    mysqli_query($conn, "UPDATE penilaian SET nilai = $nilai_val WHERE id_alternatif = $id_alt AND id_kriteria = $id_crit");
                } else {
                    mysqli_query($conn, "INSERT INTO penilaian (id_alternatif, id_kriteria, nilai) VALUES ($id_alt, $id_crit, $nilai_val)");
                }
            }
        }
    }
    $_SESSION['pesan_sukses'] = "Data penilaian alternatif berhasil diperbarui!";
    header("Location: index.php");
    exit();
}

// PROSES RESET / HAPUS SEMUA PENILAIAN
if (isset($_POST['reset_penilaian'])) {
    mysqli_query($conn, "DELETE FROM penilaian");
    $_SESSION['pesan_sukses'] = "Semua data penilaian berhasil direset!";
    header("Location: index.php");
    exit();
}

include "../layout/header.php";
include "../layout/sidebar.php";

// Ambil semua kriteria
$q_crit = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
$kriteria_arr = [];
while ($c = mysqli_fetch_assoc($q_crit)) {
    $kriteria_arr[] = $c;
}

// Ambil semua alternatif JOIN produk (untuk mendapatkan HPP)
$q_alt = mysqli_query($conn, "
    SELECT a.*, p.nama_produk, p.hpp
    FROM alternatif a
    LEFT JOIN produk p ON p.id_produk = a.id_produk
    ORDER BY CAST(SUBSTRING(a.kode_alternatif, 2) AS UNSIGNED) ASC
");
$alternatif_arr = [];
while ($a = mysqli_fetch_assoc($q_alt)) {
    $alternatif_arr[] = $a;
}
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-pencil-square"></i> Manajemen Penilaian Alternatif</h5>
            <small>Input & edit matriks keputusan untuk setiap alternatif pada tiap kriteria</small>
        </div>
    </div>

    <div class="page-card">
        <h3>Matriks Penilaian Alternatif</h3>
        <p class="page-subtitle">Isi nilai parameter keputusan yang nantinya akan dihitung dengan metode SAW</p>
        <hr class="page-divider">

        <?php if (isset($_SESSION['pesan_sukses'])): ?>
            <div class="alert-sukses">
                <i class="bi bi-check-circle-fill"></i> <?= $_SESSION['pesan_sukses']; ?>
            </div>
            <?php unset($_SESSION['pesan_sukses']); ?>
        <?php endif; ?>

        <!-- FITUR PENGISIAN CEPAT (BATCH FILL & AUTO HPP) -->
        <div style="background: var(--bg-section); border: 1.5px solid var(--border); border-radius: var(--radius-sm); padding: 18px 20px; margin-bottom: 22px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                <strong style="font-size:14px; color:var(--teks-utama);">
                    <i class="bi bi-lightning-charge-fill" style="color:var(--kuning-utama);"></i>
                    Fitur Pengisian Cepat (Batch Fill & Auto HPP)
                </strong>
                <button type="button" class="btn-info" onclick="autoFillHPP()" style="padding:6px 14px; font-size:12.5px;">
                    <i class="bi bi-arrow-repeat"></i> Auto-Isi C1 dari HPP Produk
                </button>
            </div>
            <p style="font-size:12.5px; color:var(--teks-muted); margin-bottom:14px; line-height:1.6;">
                Ketik angka pada kriteria yang ingin diisi serentak lalu klik <strong>Terapkan</strong> untuk mengubah semua baris sekaligus. Anda tetap bebas mengubah angka pada produk tertentu secara manual.
            </p>

            <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                <?php foreach ($kriteria_arr as $c): ?>
                    <div style="display:flex; align-items:center; gap:6px; background:var(--putih); border:1px solid var(--border); padding:6px 10px; border-radius:6px;">
                        <span style="font-weight:700; font-size:12.5px; color:var(--merah-utama);"><?= htmlspecialchars($c['kode_kriteria']); ?>:</span>
                        <input type="number" step="any" id="quick_val_<?= $c['id_kriteria']; ?>" placeholder="Angka..." style="width:85px; padding:4px 8px; border:1px solid var(--border); border-radius:4px; font-size:13px;" onkeydown="if(event.key==='Enter'){event.preventDefault(); applyBatchFill(<?= $c['id_kriteria']; ?>);}">
                        <button type="button" class="btn-edit" onclick="applyBatchFill(<?= $c['id_kriteria']; ?>)" style="padding:4px 10px; font-size:12px;" title="Set semua baris <?= htmlspecialchars($c['kode_kriteria']); ?>">
                            Terapkan
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <form method="POST" action="">
            <div style="overflow-x: auto;">
                <table class="spk-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 80px;">Kode</th>
                            <th class="text-left">Nama Alternatif (Harga Jual)</th>
                            <?php foreach ($kriteria_arr as $c): ?>
                                <th>
                                    <?= htmlspecialchars($c['kode_kriteria']); ?><br>
                                    <span style="font-size:11px; font-weight:normal; opacity:0.9;">(<?= htmlspecialchars($c['nama_kriteria']); ?>)</span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (count($alternatif_arr) == 0) {
                        echo "<tr><td colspan='" . (3 + count($kriteria_arr)) . "' style='padding: 30px; text-align: center; color: var(--teks-muted);'>Belum ada data alternatif. Silakan tambahkan alternatif terlebih dahulu.</td></tr>";
                    }
                    $no = 1;
                    foreach ($alternatif_arr as $alt):
                        $id_alt = intval($alt['id_alternatif']);
                        $hpp_produk = floatval($alt['hpp'] ?? 0);
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($alt['kode_alternatif']); ?></strong></td>
                            <td class="text-left">
                                <strong><?= htmlspecialchars($alt['nama_alternatif']); ?></strong>
                                <?php if ($hpp_produk > 0): ?>
                                    <br><small style="color:var(--teks-muted);">HPP: Rp <?= number_format($hpp_produk, 0, ',', '.'); ?></small>
                                <?php endif; ?>
                            </td>

                            <?php foreach ($kriteria_arr as $crit):
                                $id_crit = intval($crit['id_kriteria']);
                                $is_c1 = ($crit['kode_kriteria'] == 'C1' || strpos(strtolower($crit['nama_kriteria']), 'produksi') !== false);

                                $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_crit");
                                $val_data = mysqli_fetch_assoc($q_val);
                                $nilai_sekarang = $val_data ? floatval($val_data['nilai']) : 0;

                                // C1 (Biaya Produksi) otomatis SELALU diambil dari HPP Produk
                                if ($is_c1 && $hpp_produk > 0) {
                                    $nilai_sekarang = $hpp_produk;
                                }
                            ?>
                                <td>
                                    <input type="number" step="any"
                                           name="nilai[<?= $id_alt; ?>][<?= $id_crit; ?>]"
                                           value="<?= $nilai_sekarang; ?>"
                                           data-hpp="<?= $hpp_produk; ?>"
                                           class="input-nilai crit-input-<?= $id_crit; ?> <?= $is_c1 ? 'c1-hpp-input' : ''; ?>"
                                           onfocus="if(this.value=='0')this.value='';"
                                           onblur="if(this.value=='')this.value='0';" required>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (count($alternatif_arr) > 0 && count($kriteria_arr) > 0): ?>
                <div class="form-actions" style="justify-content: flex-end;">
                    <button type="submit" name="reset_penilaian" class="btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus/mereset semua data penilaian?');">
                        <i class="bi bi-trash-fill"></i> Reset Semua Penilaian
                    </button>
                    <button type="submit" name="update_penilaian" class="btn-simpan">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan Nilai
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
function applyBatchFill(idCrit) {
    const inputEl = document.getElementById('quick_val_' + idCrit);
    const val = inputEl.value;
    if (val === '') {
        alert('Masukkan angka terlebih dahulu.');
        return;
    }
    const inputs = document.querySelectorAll('.crit-input-' + idCrit);
    inputs.forEach(input => {
        input.value = val;
    });
}

function autoFillHPP() {
    const inputs = document.querySelectorAll('.c1-hpp-input');
    let count = 0;
    inputs.forEach(input => {
        const hpp = input.getAttribute('data-hpp');
        if (hpp && parseFloat(hpp) > 0) {
            input.value = hpp;
            count++;
        }
    });
    if (count > 0) {
        alert('Berhasil mengisi ' + count + ' baris Biaya Produksi (C1) otomatis dari HPP Produk!');
    } else {
        alert('Tidak ada data HPP produk yang ditemukan.');
    }
}
</script>

<?php include "../layout/footer.php"; ?>