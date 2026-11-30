<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
require_once "../saw/helper.php";

$jenis_laporan = intval($_GET['jenis'] ?? 1);
if ($jenis_laporan < 1 || $jenis_laporan > 6) $jenis_laporan = 1;

include "../layout/header.php";
include "../layout/sidebar.php";

// Fetch shared data
$q_kriteria = mysqli_query($conn, "SELECT k.*, b.bobot FROM kriteria k LEFT JOIN bobot b ON k.id_kriteria = b.id_kriteria ORDER BY k.kode_kriteria ASC");
$kriteria_list = [];
while ($k = mysqli_fetch_assoc($q_kriteria)) {
    $kriteria_list[] = $k;
}

$q_alt = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY CAST(SUBSTRING(kode_alternatif,2) AS UNSIGNED) ASC");
$alternatif_list = [];
while ($alt = mysqli_fetch_assoc($q_alt)) {
    $alternatif_list[] = $alt;
}

// Compute SAW for Laporan 1 & 2
$max_min = [];
foreach ($kriteria_list as $crit) {
    $id_c = intval($crit['id_kriteria']);
    $atribut = strtolower($crit['atribut']);

    if ($atribut == 'benefit' || $atribut == 'b') {
        $q_mm = mysqli_query($conn, "SELECT MAX(nilai) as hasil FROM penilaian WHERE id_kriteria = $id_c");
    } else {
        $q_mm = mysqli_query($conn, "SELECT MIN(nilai) as hasil FROM penilaian WHERE id_kriteria = $id_c");
    }
    $d_mm = mysqli_fetch_assoc($q_mm);
    $max_min[$id_c] = ($d_mm['hasil'] > 0) ? floatval($d_mm['hasil']) : 1;
}

$hasil_saw = [];
$matriks_normalisasi = [];

foreach ($alternatif_list as $alt) {
    $id_alt = intval($alt['id_alternatif']);
    $total_v = 0;
    $matriks_normalisasi[$id_alt] = [];

    foreach ($kriteria_list as $crit) {
        $id_c = intval($crit['id_kriteria']);
        $val_b = floatval($crit['bobot'] ?? 0);
        $bobot = $val_b > 1 ? $val_b / 100 : $val_b;
        $atribut = strtolower($crit['atribut']);

        $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_c");
        $val_res = mysqli_fetch_assoc($q_val);
        $x_val = $val_res ? floatval($val_res['nilai']) : 0;
        $divider = $max_min[$id_c];

        if ($divider == 0) {
            $r_val = 0;
        } else {
            if ($atribut == 'benefit' || $atribut == 'b') {
                $r_val = $x_val / $divider;
            } else {
                $r_val = ($x_val == 0) ? 0 : ($divider / $x_val);
            }
        }

        $matriks_normalisasi[$id_alt][$id_c] = $r_val;
        $total_v += ($bobot * $r_val);
    }

    $hasil_saw[] = [
        'kode' => $alt['kode_alternatif'],
        'nama' => $alt['nama_alternatif'],
        'deskripsi' => $alt['deskripsi'],
        'nilai_v' => $total_v
    ];
}

usort($hasil_saw, function($a, $b) {
    return $b['nilai_v'] <=> $a['nilai_v'];
});
?>

<style>
    .card-laporan {
        background: var(--putih);
        padding: 30px;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
    }
    .header-laporan {
        text-align: center;
        margin-bottom: 25px;
    }
    .header-laporan h2 {
        margin: 0;
        color: var(--merah-utama);
        font-size: 22px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .header-laporan h3 {
        margin: 5px 0 0;
        color: var(--teks-utama);
        font-size: 15px;
        font-weight: 600;
    }
    .header-laporan p {
        color: var(--teks-muted);
        font-size: 13px;
        margin-top: 5px;
    }
    .table-laporan {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        margin-bottom: 25px;
        background: var(--putih);
    }
    .table-laporan th, .table-laporan td {
        padding: 10px 12px;
        text-align: center;
        border: 1px solid var(--border);
        font-size: 13.5px;
    }
    .table-laporan th {
        background-color: var(--merah-utama);
        color: var(--putih);
        font-weight: 600;
    }

    .report-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .report-tab {
        padding: 10px 16px;
        border-radius: var(--radius-sm);
        background: var(--bg-section);
        color: var(--teks-utama);
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        border: 1.5px solid var(--border);
        transition: all 0.2s ease;
    }
    .report-tab:hover {
        background: var(--merah-bg);
        border-color: var(--merah-utama);
        color: var(--merah-utama);
    }
    .report-tab.active {
        background: var(--merah-utama);
        color: var(--putih);
        border-color: var(--merah-utama);
    }

    /* PRINT STYLES FOR A4 */
    @media print {
        body * {
            visibility: hidden;
        }
        #area-laporan, #area-laporan * {
            visibility: visible;
        }
        #area-laporan {
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 100%;
            max-width: 210mm;
            padding: 10mm;
            margin: 0;
            box-shadow: none;
            background: white;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="content">
    <div class="topbar no-print">
        <div>
            <h5><i class="bi bi-file-earmark-text-fill"></i> Laporan & Cetak</h5>
            <small>Pilih laporan yang ingin ditampilkan dan dicetak</small>
        </div>
    </div>

    <div class="card card-laporan">
        
        <!-- PILIHAN TABS LAPORAN -->
        <div class="no-print">
            <label style="font-weight: 700; color: var(--teks-utama); margin-bottom: 10px; display: block; font-size: 14px;">
                <i class="bi bi-journal-text" style="color:var(--merah-utama);"></i> Pilih Jenis Laporan:
            </label>
            <div class="report-tabs">
                <a href="?jenis=1" class="report-tab <?= ($jenis_laporan == 1) ? 'active' : ''; ?>">
                    1. Perangkingan & Rekomendasi
                </a>
                <a href="?jenis=2" class="report-tab <?= ($jenis_laporan == 2) ? 'active' : ''; ?>">
                    2. Matriks Keputusan & Normalisasi
                </a>
                <a href="?jenis=3" class="report-tab <?= ($jenis_laporan == 3) ? 'active' : ''; ?>">
                    3. Data Produk & HPP
                </a>
                <a href="?jenis=4" class="report-tab <?= ($jenis_laporan == 4) ? 'active' : ''; ?>">
                    4. Data Kriteria & Bobot
                </a>
                <a href="?jenis=5" class="report-tab <?= ($jenis_laporan == 5) ? 'active' : ''; ?>">
                    5. Data Alternatif & Penilaian
                </a>
                <a href="?jenis=6" class="report-tab <?= ($jenis_laporan == 6) ? 'active' : ''; ?>">
                    <i class="bi bi-currency-dollar"></i> 6. Perkiraan Harga Jual
                </a>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
                <button onclick="window.print()" class="btn-cetak">
                    <i class="bi bi-printer-fill"></i> Cetak Laporan Ini (PDF)
                </button>
            </div>
            <hr class="page-divider">
        </div>

        <!-- AREA UTAMA LAPORAN YANG AKAN DICETAK -->
        <div id="area-laporan">
            <div class="header-laporan">
                <h2>UMKM BAKSO ONNY</h2>
                <?php if ($jenis_laporan == 1): ?>
                    <h3>LAPORAN HASIL PERANGKINGAN & REKOMENDASI HARGA JUAL (SAW)</h3>
                <?php elseif ($jenis_laporan == 2): ?>
                    <h3>LAPORAN MATRIKS KEPUTUSAN DAN NORMALISASI SAW</h3>
                <?php elseif ($jenis_laporan == 3): ?>
                    <h3>LAPORAN DATA PRODUK DAN HARGA POKOK PENJUALAN (HPP)</h3>
                <?php elseif ($jenis_laporan == 4): ?>
                    <h3>LAPORAN DATA KRITERIA DAN BOBOT PENILAIAN SAW</h3>
                <?php elseif ($jenis_laporan == 5): ?>
                    <h3>LAPORAN DATA ALTERNATIF DAN MATRIKS PENILAIAN</h3>
                <?php elseif ($jenis_laporan == 6): ?>
                    <h3>LAPORAN PERKIRAAN HARGA JUAL PRODUK BAKSO</h3>
                <?php endif; ?>
            </div>
            <hr style="border: none; border-top: 2px solid var(--merah-utama); margin-bottom: 20px;">

            <!-- KONTEN LAPORAN TERPILIH -->
            <?php if ($jenis_laporan == 1): ?>
                <!-- LAPORAN 1: PERANGKINGAN & REKOMENDASI -->
                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">Hasil Perangkingan Nilai Preferensi (V)</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th style="width:70px;">Peringkat</th>
                            <th>Kode</th>
                            <th>Alternatif Harga Jual</th>
                            <th>Deskripsi</th>
                            <th>Nilai Preferensi (V)</th>
                            <th>Status Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    foreach ($hasil_saw as $hs) {
                        echo "<tr>";
                        echo "<td><b>{$no}</b></td>";
                        echo "<td>" . htmlspecialchars($hs['kode']) . "</td>";
                        echo "<td style='text-align: left; padding-left: 15px;'>" . htmlspecialchars($hs['nama']) . "</td>";
                        echo "<td style='text-align: left; padding-left: 15px;'>" . htmlspecialchars($hs['deskripsi']) . "</td>";
                        echo "<td><b>" . number_format($hs['nilai_v'], 4) . "</b></td>";
                        if ($no == 1) {
                            echo "<td><span class='badge-rekomendasi'>Rekomendasi Utama</span></td>";
                        } else {
                            echo "<td style='color: var(--teks-muted);'>Alternatif Lain</td>";
                        }
                        echo "</tr>";
                        $no++;
                    }
                    if (count($hasil_saw) == 0) {
                        echo "<tr><td colspan='6' style='padding:20px; color:var(--teks-muted);'>Belum ada data alternatif untuk dihitung.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>

                <?php if (count($hasil_saw) > 0): ?>
                <div style="margin-top: 20px; background: var(--bg-section); padding: 18px; border-left: 4px solid var(--merah-utama); border-radius: var(--radius-sm);">
                    <b style="color: var(--teks-utama); font-size:14px;">Kesimpulan Rekomendasi:</b>
                    <p style="margin: 6px 0 0; color: var(--teks-utama); font-size: 13.5px; line-height:1.6;">
                        Berdasarkan hasil perhitungan metode Simple Additive Weighting (SAW), alternatif harga jual yang paling optimal dan direkomendasikan adalah <b><?= htmlspecialchars($hasil_saw[0]['nama']); ?></b> dengan perolehan nilai preferensi tertinggi sebesar <b><?= number_format($hasil_saw[0]['nilai_v'], 4); ?></b>.
                    </p>
                </div>
                <?php endif; ?>

            <?php elseif ($jenis_laporan == 2): ?>
                <!-- LAPORAN 2: MATRIKS KEPUTUSAN & NORMALISASI -->
                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">1. Matriks Keputusan (X)</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php foreach ($kriteria_list as $crit) {
                                echo "<th>" . htmlspecialchars($crit['kode_kriteria']) . "</th>";
                            } ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($alternatif_list as $alt):
                        $id_alt = intval($alt['id_alternatif']);
                    ?>
                        <tr>
                            <td style="text-align: left; padding-left: 15px;"><b><?= htmlspecialchars($alt['nama_alternatif']); ?></b></td>
                            <?php foreach ($kriteria_list as $crit):
                                $id_c = intval($crit['id_kriteria']);
                                $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_c");
                                $v_res = mysqli_fetch_assoc($q_val);
                                $val = $v_res ? $v_res['nilai'] : 0;
                            ?>
                                <td><?= $val; ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <h4 style="color: var(--teks-utama); margin-bottom: 10px; margin-top:25px; font-size:15px; font-weight:700;">2. Matriks Normalisasi (R)</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php foreach ($kriteria_list as $crit) {
                                echo "<th>" . htmlspecialchars($crit['kode_kriteria']) . " (" . ucfirst($crit['atribut']) . ")</th>";
                            } ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($alternatif_list as $alt):
                        $id_alt = intval($alt['id_alternatif']);
                    ?>
                        <tr>
                            <td style="text-align: left; padding-left: 15px;"><b><?= htmlspecialchars($alt['nama_alternatif']); ?></b></td>
                            <?php foreach ($kriteria_list as $crit):
                                $id_c = intval($crit['id_kriteria']);
                                $norm_val = $matriks_normalisasi[$id_alt][$id_c] ?? 0;
                            ?>
                                <td><?= number_format($norm_val, 4); ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ($jenis_laporan == 3): ?>
                <!-- LAPORAN 3: DATA PRODUK & HPP -->
                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">Daftar Produk & Biaya HPP</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi Produk</th>
                            <th>Harga Pokok Penjualan (HPP)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $q_p = mysqli_query($conn, "SELECT * FROM produk ORDER BY id_produk ASC");
                    $no = 1;
                    while ($p = mysqli_fetch_assoc($q_p)):
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($p['kode_produk']); ?></b></td>
                            <td style="text-align: left; padding-left: 15px;"><?= htmlspecialchars($p['nama_produk']); ?></td>
                            <td style="text-align: left; padding-left: 15px;"><?= htmlspecialchars($p['deskripsi']); ?></td>
                            <td><b>Rp <?= number_format($p['hpp'], 0, ',', '.'); ?></b></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

            <?php elseif ($jenis_laporan == 4): ?>
                <!-- LAPORAN 4: DATA KRITERIA & BOBOT -->
                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">Parameter Kriteria & Persentase Bobot Penilaian</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Atribut</th>
                            <th>Bobot (%)</th>
                            <th>Bobot Desimal (W)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $tot_b = 0;
                    foreach ($kriteria_list as $k):
                        $val_b = floatval($k['bobot'] ?? 0);
                        $tot_b += $val_b;
                        $b_dec = $val_b > 1 ? $val_b / 100 : $val_b;
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($k['kode_kriteria']); ?></b></td>
                            <td style="text-align: left; padding-left: 15px;"><?= htmlspecialchars($k['nama_kriteria']); ?></td>
                            <td><?= ucfirst($k['atribut']); ?></td>
                            <td><?= number_format($val_b, 2); ?>%</td>
                            <td><b><?= number_format($b_dec, 4); ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                        <tr style="font-weight: bold; background: var(--bg-section);">
                            <td colspan="4" style="text-align: right; padding-right: 15px;">Total Bobot:</td>
                            <td><?= number_format($tot_b, 2); ?>%</td>
                            <td>1.0000</td>
                        </tr>
                    </tbody>
                </table>

            <?php elseif ($jenis_laporan == 5): ?>
                <!-- LAPORAN 5: DATA ALTERNATIF & PENILAIAN -->
                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">Daftar Alternatif Harga & Nilai Parameter Penilaian</h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th style="width:50px;">No</th>
                            <th>Kode</th>
                            <th>Nama Alternatif</th>
                            <?php foreach ($kriteria_list as $crit): ?>
                                <th><?= htmlspecialchars($crit['kode_kriteria']); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    foreach ($alternatif_list as $alt):
                        $id_alt = intval($alt['id_alternatif']);
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><b><?= htmlspecialchars($alt['kode_alternatif']); ?></b></td>
                            <td style="text-align: left; padding-left: 15px;"><?= htmlspecialchars($alt['nama_alternatif']); ?></td>
                            <?php foreach ($kriteria_list as $crit):
                                $id_c = intval($crit['id_kriteria']);
                                $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_c");
                                $v_res = mysqli_fetch_assoc($q_val);
                                $val = $v_res ? $v_res['nilai'] : 0;
                            ?>
                                <td><?= $val; ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ($jenis_laporan == 6): ?>
                <!-- LAPORAN 6: PERKIRAAN HARGA JUAL -->
                <?php
                // Hitung ulang Vi untuk setiap alternatif
                $max_min_hj = [];
                foreach ($kriteria_list as $crit) {
                    $id_c = intval($crit['id_kriteria']);
                    $atribut = strtolower($crit['atribut']);
                    if ($atribut == 'benefit' || $atribut == 'b') {
                        $q_mm2 = mysqli_query($conn, "SELECT MAX(nilai) as hasil FROM penilaian WHERE id_kriteria = $id_c");
                    } else {
                        $q_mm2 = mysqli_query($conn, "SELECT MIN(nilai) as hasil FROM penilaian WHERE id_kriteria = $id_c");
                    }
                    $d_mm2 = mysqli_fetch_assoc($q_mm2);
                    $max_min_hj[$id_c] = ($d_mm2['hasil'] > 0) ? floatval($d_mm2['hasil']) : 1;
                }

                // Ambil alternatif dengan HPP dari produk
                $q_alt_hj = mysqli_query($conn, "
                    SELECT a.id_alternatif, a.kode_alternatif, a.nama_alternatif, a.deskripsi,
                           p.nama_produk, p.hpp
                    FROM alternatif a
                    LEFT JOIN produk p ON p.id_produk = a.id_produk
                    ORDER BY CAST(SUBSTRING(a.kode_alternatif,2) AS UNSIGNED) ASC
                ");
                $alt_hj_list = [];
                while ($a2 = mysqli_fetch_assoc($q_alt_hj)) {
                    $alt_hj_list[] = $a2;
                }

                // Hitung Vi dan harga jual
                $hj_laporan = [];
                foreach ($alt_hj_list as $a2) {
                    $id_alt2 = intval($a2['id_alternatif']);
                    $vi2 = 0;
                    foreach ($kriteria_list as $crit) {
                        $id_c = intval($crit['id_kriteria']);
                        $val_b2 = floatval($crit['bobot'] ?? 0);
                        $bobot2 = $val_b2 > 1 ? $val_b2 / 100 : $val_b2;
                        $atribut2 = strtolower($crit['atribut']);
                        $q_v2 = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt2 AND id_kriteria = $id_c");
                        $vr2 = mysqli_fetch_assoc($q_v2);
                        $x2 = $vr2 ? floatval($vr2['nilai']) : 0;
                        $div2 = $max_min_hj[$id_c];
                        if ($div2 == 0) { $r2 = 0; }
                        elseif ($atribut2 == 'benefit' || $atribut2 == 'b') { $r2 = $x2 / $div2; }
                        else { $r2 = ($x2 == 0) ? 0 : ($div2 / $x2); }
                        $vi2 += $bobot2 * $r2;
                    }
                    $hpp2 = floatval($a2['hpp']);
                    $hj2  = $hpp2 * (1 + $vi2);
                    $hj_laporan[] = [
                        'kode'        => $a2['kode_alternatif'],
                        'nama'        => $a2['nama_alternatif'],
                        'nama_produk' => $a2['nama_produk'] ?: $a2['nama_alternatif'],
                        'deskripsi'   => $a2['deskripsi'],
                        'hpp'         => $hpp2,
                        'vi'          => $vi2,
                        'markup_pct'  => $vi2 * 100,
                        'harga_jual'  => $hj2,
                        'keuntungan'  => $hj2 - $hpp2,
                    ];
                }
                usort($hj_laporan, fn($a,$b) => $b['vi'] <=> $a['vi']);
                ?>

                <h4 style="color: var(--teks-utama); margin-bottom: 10px; font-size:15px; font-weight:700;">
                    Tabel Perkiraan Harga Jual Produk &mdash;
                    <span style="font-size:13px; font-weight:400; color:var(--teks-muted);">
                        Rumus: Harga Jual = HPP &times; (1 + V<sub>i</sub>)
                    </span>
                </h4>
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th style="width:60px;">Ranking</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>HPP (Rp)</th>
                            <th>Nilai V<sub>i</sub></th>
                            <th>Markup (%)</th>
                            <th>Perkiraan Harga Jual (Rp)</th>
                            <th>Keuntungan / Unit (Rp)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no_hj = 1;
                    foreach ($hj_laporan as $h2) {
                        echo "<tr>";
                        echo "<td><b>#{$no_hj}</b></td>";
                        echo "<td><b>" . htmlspecialchars($h2['kode']) . "</b></td>";
                        echo "<td style='text-align:left; padding-left:12px;'>" . htmlspecialchars($h2['nama_produk']) . "</td>";
                        echo "<td><b>Rp " . number_format($h2['hpp'],0,',','.') . "</b></td>";
                        echo "<td>" . number_format($h2['vi'],4) . "</td>";
                        echo "<td>" . number_format($h2['markup_pct'],2) . "%</td>";
                        echo "<td style='font-weight:700; color:var(--merah-utama);'>Rp " . number_format($h2['harga_jual'],0,',','.') . "</td>";
                        echo "<td style='color:var(--merah-muda);'>+ Rp " . number_format($h2['keuntungan'],0,',','.') . "</td>";
                        echo "<td>" . ($no_hj==1 ? "<b style='color:var(--kuning-gelap);'>&#9733; Terbaik</b>" : "-") . "</td>";
                        echo "</tr>";
                        $no_hj++;
                    }
                    if (count($hj_laporan) == 0) {
                        echo "<tr><td colspan='9' style='padding:20px;color:var(--teks-muted);'>Belum ada data.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>

                <?php if (count($hj_laporan) > 0): $terbaik2 = $hj_laporan[0]; ?>
                <div style="margin-top:18px; background:var(--merah-bg); border-left:4px solid var(--merah-utama); padding:16px 20px; border-radius:6px;">
                    <b style="color:var(--merah-utama);">Kesimpulan:</b>
                    <p style="margin:6px 0 0; font-size:13.5px; line-height:1.8; color:var(--teks-utama);">
                        Produk <b><?= htmlspecialchars($terbaik2['nama_produk']) ?></b> (<?= htmlspecialchars($terbaik2['kode']) ?>)
                        mendapatkan rekomendasi harga jual tertinggi sebesar
                        <b style="color:var(--merah-utama);">Rp <?= number_format($terbaik2['harga_jual'],0,',','.') ?></b>
                        dengan nilai preferensi V<sub>i</sub> = <?= number_format($terbaik2['vi'],4) ?>,
                        markup <?= number_format($terbaik2['markup_pct'],2) ?>%,
                        dan keuntungan per unit Rp <?= number_format($terbaik2['keuntungan'],0,',','.') ?>.
                    </p>
                </div>
                <?php endif; ?>

            <?php endif; ?>

            <!-- TIMELINE BAWAH KANAN -->
            <div style="margin-top: 50px; display: flex; justify-content: flex-end; text-align: center;">
                <div style="min-width: 240px;">
                    <p style="margin: 0; color: var(--teks-utama); font-size: 13.5px;">
                        Jakarta, <?= tanggal_indo(date('Y-m-d')); ?>
                    </p>
                    <p style="margin: 4px 0 0; font-weight: 700; color: var(--teks-utama); font-size: 14px;">
                        Pemilik UMKM Bakso Onny
                    </p>
                    <br><br><br><br>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; color: var(--teks-utama); font-size: 14px;">
                        ____________________
                    </p>
                </div>
            </div>

        </div>

    </div>
</div>

<?php include "../layout/footer.php"; ?>