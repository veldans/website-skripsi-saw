<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-calculator-fill"></i> Perhitungan SAW</h5>
            <small>Matriks keputusan, normalisasi, dan perangkingan preferensi seluruh alternatif</small>
        </div>
    </div>

    <div class="page-card">
        <h3>Perhitungan Simple Additive Weighting (SAW)</h3>
        <p class="page-subtitle">Perhitungan tahapan kalkulasi dan hasil perangkingan untuk seluruh alternatif harga jual</p>
        <hr class="page-divider">

        <!-- 1. DATA KRITERIA & BOBOT -->
        <h4 style="color: var(--teks-utama); margin-bottom: 12px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-1-circle-fill" style="color:var(--merah-utama);"></i> 1. Data Kriteria & Bobot (W)
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot (W)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // FIX: JOIN dengan tabel bobot agar nilai bobot terdeteksi
                $q_kriteria = mysqli_query($conn, "SELECT k.*, b.bobot FROM kriteria k LEFT JOIN bobot b ON k.id_kriteria = b.id_kriteria ORDER BY k.kode_kriteria ASC");
                $kriteria_list = [];
                while ($k = mysqli_fetch_assoc($q_kriteria)) {
                    $kriteria_list[] = $k;
                    $atribut_lower = strtolower($k['atribut']);
                    $badge_class = ($atribut_lower == 'benefit' || $atribut_lower == 'b') ? 'badge-benefit' : 'badge-cost';
                    $val_bobot = floatval($k['bobot'] ?? 0);
                    $bobot_decimal = $val_bobot > 1 ? $val_bobot / 100 : $val_bobot;

                    echo "<tr>
                            <td><b>" . htmlspecialchars($k['kode_kriteria']) . "</b></td>
                            <td style='text-align: left; padding-left: 20px;'>" . htmlspecialchars($k['nama_kriteria']) . "</td>
                            <td><span class='{$badge_class}'>" . ucfirst($k['atribut']) . "</span></td>
                            <td><b>" . number_format($bobot_decimal, 4) . "</b></td>
                          </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- 2. MATRIKS KEPUTUSAN (X) -->
        <h4 style="color: var(--teks-utama); margin-bottom: 12px; margin-top: 25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-2-circle-fill" style="color:var(--merah-utama);"></i> 2. Matriks Keputusan (X)
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Alternatif Harga Jual</th>
                        <?php foreach ($kriteria_list as $crit) {
                            echo "<th>" . htmlspecialchars($crit['kode_kriteria']) . "<br><small style='font-weight: normal; opacity:0.85;'>(" . htmlspecialchars($crit['nama_kriteria']) . ")</small></th>";
                        } ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                // FIX: Tampilkan seluruh alternatif tanpa filter produk
                $q_alt = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY CAST(SUBSTRING(kode_alternatif,2) AS UNSIGNED) ASC");
                $alternatif_list = [];
                while ($alt = mysqli_fetch_assoc($q_alt)) {
                    $alternatif_list[] = $alt;
                    echo "<tr>";
                    echo "<td style='text-align: left; padding-left: 20px;'><b>" . htmlspecialchars($alt['nama_alternatif']) . "</b><br><small style='color: var(--teks-muted);'>" . htmlspecialchars($alt['deskripsi']) . "</small></td>";

                    foreach ($kriteria_list as $crit) {
                        $id_alt = intval($alt['id_alternatif']);
                        $id_crit = intval($crit['id_kriteria']);

                        $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_crit");
                        $val_data = mysqli_fetch_assoc($q_val);
                        $nilai = $val_data ? $val_data['nilai'] : 0;

                        echo "<td>{$nilai}</td>";
                    }
                    echo "</tr>";
                }
                if (count($alternatif_list) == 0) {
                    echo "<tr><td colspan='" . (1 + count($kriteria_list)) . "' style='padding:20px; color:var(--teks-muted);'>Belum ada data alternatif.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- 3. NORMALISASI MATRIKS (R) & PERANGKINGAN PREFERENSI (V) -->
        <h4 style="color: var(--teks-utama); margin-bottom: 12px; margin-top: 25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-3-circle-fill" style="color:var(--merah-utama);"></i> 3. Normalisasi Matriks (R) & Perangkingan Preferensi (V)
        </h4>
        <?php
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
        foreach ($alternatif_list as $alt) {
            $id_alt = intval($alt['id_alternatif']);
            $total_v = 0;

            foreach ($kriteria_list as $crit) {
                $id_c = intval($crit['id_kriteria']);
                $val_b = floatval($crit['bobot'] ?? 0);
                $bobot = $val_b > 1 ? $val_b / 100 : $val_b;
                $atribut = strtolower($crit['atribut']);

                $q_val = mysqli_query($conn, "SELECT nilai FROM penilaian WHERE id_alternatif = $id_alt AND id_kriteria = $id_c");
                $val_data = mysqli_fetch_assoc($q_val);
                $x_val = $val_data ? floatval($val_data['nilai']) : 0;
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

                $total_v += ($bobot * $r_val);
            }

            $hasil_saw[] = [
                'nama_alternatif' => $alt['nama_alternatif'],
                'deskripsi' => $alt['deskripsi'],
                'nilai_v' => $total_v
            ];
        }

        usort($hasil_saw, function($a, $b) {
            return $b['nilai_v'] <=> $a['nilai_v'];
        });
        ?>

        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th style="width:70px;">Peringkat</th>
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
                    echo "<td style='text-align: left; padding-left: 20px;'>" . htmlspecialchars($hs['nama_alternatif']) . "</td>";
                    echo "<td style='text-align: left; padding-left: 20px;'>" . htmlspecialchars($hs['deskripsi']) . "</td>";
                    echo "<td><b>" . number_format($hs['nilai_v'], 4) . "</b></td>";
                    if ($no == 1) {
                        echo "<td><span class='badge-rekomendasi'><i class='bi bi-trophy-fill' style='color:var(--kuning-utama);'></i> Rekomendasi Utama (Terbaik)</span></td>";
                    } else {
                        echo "<td style='color: var(--teks-muted);'>Alternatif Lain</td>";
                    }
                    echo "</tr>";
                    $no++;
                }
                if (count($hasil_saw) == 0) {
                    echo "<tr><td colspan='5' style='padding:20px; color:var(--teks-muted);'>Belum ada data alternatif untuk dihitung.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>

        <!-- HARGA JUAL SECTION -->
        <hr class="page-divider" style="margin-top:30px;">
        <h4 style="color: var(--teks-utama); margin-bottom: 12px; margin-top: 25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-currency-dollar" style="color:var(--merah-utama);"></i> 4. Perkiraan Harga Jual Produk
        </h4>
        <p class="page-subtitle" style="margin-bottom:16px;">
            Estimasi harga jual dihitung dengan rumus:
            <code style="background:var(--bg-section); padding:2px 8px; border-radius:4px; font-size:13px;">
                Harga Jual = HPP × (1 + V<sub>i</sub>)
            </code>
        </p>

        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th style="width:60px;">Ranking</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>HPP (Rp)</th>
                        <th>Nilai V<sub>i</sub></th>
                        <th>Markup (%)</th>
                        <th style="background:var(--merah-utama); color:#fff;">Perkiraan Harga Jual (Rp)</th>
                        <th>Keuntungan / Unit (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Ambil data produk JOIN alternatif untuk HPP
                $q_hj_alt = mysqli_query($conn, "
                    SELECT a.id_alternatif, a.kode_alternatif, a.nama_alternatif,
                           p.nama_produk, p.hpp
                    FROM alternatif a
                    LEFT JOIN produk p ON p.id_produk = a.id_produk
                    ORDER BY CAST(SUBSTRING(a.kode_alternatif,2) AS UNSIGNED) ASC
                ");
                $harga_jual_rows = [];
                while ($r = mysqli_fetch_assoc($q_hj_alt)) {
                    $harga_jual_rows[] = $r;
                }

                // Gunakan nilai hasil_saw yang sudah dihitung di atas (sudah terurut ranking)
                // Gabungkan Vi dari $hasil_saw dengan HPP dari produk
                $hj_by_alt = [];
                foreach ($harga_jual_rows as $hjr) {
                    $hj_by_alt[$hjr['kode_alternatif']] = $hjr;
                }

                if (count($hasil_saw) == 0) {
                    echo "<tr><td colspan='8' style='padding:20px; color:var(--teks-muted);'>Belum ada data. Pastikan penilaian sudah diinput.</td></tr>";
                }

                $rank_hj = 1;
                foreach ($hasil_saw as $hs) {
                    $kode = $hs['nama_alternatif']; // nama alternatif
                    // Cari HPP berdasarkan nama_alternatif
                    $hpp_val = 0;
                    $nama_produk_val = $hs['nama_alternatif'];
                    foreach ($harga_jual_rows as $hjr) {
                        if ($hjr['nama_alternatif'] == $hs['nama_alternatif']) {
                            $hpp_val = floatval($hjr['hpp']);
                            $nama_produk_val = $hjr['nama_produk'] ?: $hjr['nama_alternatif'];
                            break;
                        }
                    }
                    $vi        = $hs['nilai_v'];
                    $hj        = $hpp_val * (1 + $vi);
                    $untung    = $hj - $hpp_val;
                    $markup    = $vi * 100;
                    $rowBg     = ($rank_hj == 1) ? "background: var(--merah-bg);" : "";

                    echo "<tr style='{$rowBg}'>";
                    if ($rank_hj == 1) {
                        echo "<td><span style='background:var(--kuning-utama); color:#fff; padding:3px 10px; border-radius:20px; font-weight:700; font-size:13px;'>🏆 #1</span></td>";
                    } else {
                        echo "<td><b>#{$rank_hj}</b></td>";
                    }
                    echo "<td><b>" . htmlspecialchars($hs['deskripsi'] ? substr($hs['deskripsi'],0,4) : 'A'.$rank_hj) . "</b></td>";
                    echo "<td style='text-align:left; padding-left:16px;'><strong>" . htmlspecialchars($nama_produk_val) . "</strong></td>";
                    echo "<td><b>Rp " . number_format($hpp_val,0,',','.') . "</b></td>";
                    echo "<td><b>" . number_format($vi,4) . "</b></td>";
                    echo "<td><span style='background:var(--kuning-muda); color:var(--kuning-gelap); padding:2px 8px; border-radius:12px; font-size:13px; font-weight:600;'>" . number_format($markup,2) . "%</span></td>";
                    $hj_style = ($rank_hj == 1) ? "color:var(--merah-utama); font-weight:800; font-size:15px;" : "font-weight:700;";
                    echo "<td style='{$hj_style}'>Rp " . number_format($hj,0,',','.') . "</td>";
                    echo "<td style='color:var(--merah-muda); font-weight:600;'>+ Rp " . number_format($untung,0,',','.') . "</td>";
                    echo "</tr>";
                    $rank_hj++;
                }
                ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:16px; text-align:right;">
            <a href="harga_jual.php" class="btn-tambah">
                <i class="bi bi-arrow-right-circle-fill"></i> Lihat Halaman Perkiraan Harga Jual Lengkap
            </a>
        </div>

    </div>
</div>

<?php include "../layout/footer.php"; ?>