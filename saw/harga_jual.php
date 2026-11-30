<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }
include "../config/koneksi.php";
require_once "helper.php";

/*
|--------------------------------------------------------------------------
| PERKIRAAN HARGA JUAL PRODUK BAKSO
|--------------------------------------------------------------------------
| Rumus: Harga Jual = HPP × (1 + Vi)
| Vi = Nilai Preferensi SAW (hasil perhitungan metode SAW)
|--------------------------------------------------------------------------
*/

// ── 1. Ambil Kriteria & Bobot ──────────────────────────────────────────
$kriteria = [];
$q_krit = mysqli_query($conn, "
    SELECT k.id_kriteria, k.kode_kriteria, k.nama_kriteria,
           LOWER(k.atribut) AS atribut, b.bobot
    FROM kriteria k
    LEFT JOIN bobot b ON b.id_kriteria = k.id_kriteria
    ORDER BY k.kode_kriteria ASC
");
while ($row = mysqli_fetch_assoc($q_krit)) {
    $val_b = floatval($row['bobot'] ?? 0);
    $kriteria[$row['id_kriteria']] = [
        'id'      => $row['id_kriteria'],
        'kode'    => $row['kode_kriteria'],
        'nama'    => $row['nama_kriteria'],
        'atribut' => strtolower($row['atribut']),
        'bobot'   => $val_b > 1 ? $val_b / 100 : $val_b
    ];
}

// ── 2. Ambil Seluruh Alternatif (JOIN produk untuk HPP) ───────────────
$alternatif = [];
$q_alt = mysqli_query($conn, "
    SELECT a.id_alternatif, a.kode_alternatif, a.nama_alternatif, a.deskripsi,
           p.id_produk, p.kode_produk, p.nama_produk, p.hpp
    FROM alternatif a
    LEFT JOIN produk p ON p.id_produk = a.id_produk
    ORDER BY CAST(SUBSTRING(a.kode_alternatif, 2) AS UNSIGNED) ASC
");
while ($row = mysqli_fetch_assoc($q_alt)) {
    $alternatif[$row['id_alternatif']] = [
        'id'          => $row['id_alternatif'],
        'kode'        => $row['kode_alternatif'],
        'nama'        => $row['nama_alternatif'],
        'deskripsi'   => $row['deskripsi'],
        'nama_produk' => $row['nama_produk'] ?? $row['nama_alternatif'],
        'hpp'         => floatval($row['hpp'] ?? 0)
    ];
}

// ── 3. Bangun Matriks Penilaian ────────────────────────────────────────
$matriks = [];
foreach ($alternatif as $idAlt => $alt) {
    foreach ($kriteria as $idKrit => $krit) {
        $matriks[$idAlt][$idKrit] = 0;
    }
}
$q_pen = mysqli_query($conn, "SELECT id_alternatif, id_kriteria, nilai FROM penilaian");
while ($row = mysqli_fetch_assoc($q_pen)) {
    if (isset($matriks[$row['id_alternatif']])) {
        $matriks[$row['id_alternatif']][$row['id_kriteria']] = (float)$row['nilai'];
    }
}

// ── 4. Hitung Max & Min per Kriteria ──────────────────────────────────
$nilaiMax = []; $nilaiMin = [];
foreach ($kriteria as $idKrit => $krit) {
    $vals = array_column(array_map(fn($m) => $m[$idKrit] ?? 0, $matriks), null);
    $vals = array_values(array_filter(array_map(fn($m) => $m[$idKrit] ?? 0, $matriks), fn($v) => $v > 0));
    $nilaiMax[$idKrit] = count($vals) ? max($vals) : 1;
    $nilaiMin[$idKrit] = count($vals) ? min($vals) : 1;
}

// ── 5. Normalisasi & Hitung Vi ────────────────────────────────────────
$hasil = [];
foreach ($alternatif as $idAlt => $alt) {
    $vi = 0;
    foreach ($kriteria as $idKrit => $krit) {
        $x    = $matriks[$idAlt][$idKrit];
        $acuan = ($krit['atribut'] == 'benefit') ? $nilaiMax[$idKrit] : $nilaiMin[$idKrit];
        if ($acuan == 0) { $r = 0; }
        elseif ($krit['atribut'] == 'benefit') { $r = $x / $acuan; }
        else { $r = ($x == 0) ? 0 : ($acuan / $x); }
        $vi += $krit['bobot'] * $r;
    }

    $hpp        = $alt['hpp'];
    $harga_jual = $hpp * (1 + $vi);           // Harga Jual = HPP × (1 + Vi)
    $keuntungan = $harga_jual - $hpp;         // Keuntungan = Harga Jual - HPP
    $markup_pct = $vi * 100;                  // Markup %  = Vi × 100

    $hasil[$idAlt] = [
        'id'          => $idAlt,
        'kode'        => $alt['kode'],
        'nama'        => $alt['nama'],
        'nama_produk' => $alt['nama_produk'],
        'deskripsi'   => $alt['deskripsi'],
        'hpp'         => $hpp,
        'vi'          => $vi,
        'markup_pct'  => $markup_pct,
        'harga_jual'  => $harga_jual,
        'keuntungan'  => $keuntungan,
    ];

    // Simpan harga_jual ke database
    mysqli_query($conn, "
        UPDATE alternatif SET harga_jual = " . round($harga_jual) . "
        WHERE id_alternatif = $idAlt
    ");
}

// ── 6. Sorting by Vi DESC ─────────────────────────────────────────────
uasort($hasil, fn($a, $b) => $b['vi'] <=> $a['vi']);
$ranking_no = 1;
foreach ($hasil as &$h) { $h['ranking'] = $ranking_no++; }
unset($h);

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            <h5><i class="bi bi-currency-dollar"></i> Perkiraan Harga Jual</h5>
            <small>Estimasi harga jual produk bakso berdasarkan HPP dan nilai preferensi SAW</small>
        </div>
    </div>

    <div class="page-card">
        <!-- Header Info -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
            <div>
                <h3 style="margin:0;">Tabel Perkiraan Harga Jual Produk Bakso</h3>
                <p class="page-subtitle">
                    Hasil akhir rekomendasi harga jual berdasarkan metode <strong>Simple Additive Weighting (SAW)</strong>
                </p>
            </div>
            <a href="../laporan/index.php?jenis=6" class="btn-info">
                <i class="bi bi-printer-fill"></i> Cetak Laporan
            </a>
        </div>

        <!-- Formula Info Box -->
        <div style="background: var(--merah-bg); border-left: 5px solid var(--merah-utama); padding: 16px 20px; border-radius: var(--radius-sm); margin-bottom: 24px;">
            <strong style="color: var(--merah-utama); font-size: 14px;">
                <i class="bi bi-info-circle-fill"></i> Formula Perhitungan:
            </strong>
            <div style="margin-top: 8px; font-size: 13.5px; color: var(--teks-utama); line-height: 1.8;">
                <span style="font-family: monospace; background: rgba(0,0,0,0.06); padding: 2px 8px; border-radius: 4px; font-size:14px;">
                    Harga Jual = HPP × (1 + V<sub>i</sub>)
                </span>
                <br>
                <span style="color: var(--teks-muted); font-size:12.5px;">
                    HPP = Harga Pokok Produksi &nbsp;|&nbsp;
                    V<sub>i</sub> = Nilai Preferensi SAW (hasil perhitungan bobot × normalisasi)
                    &nbsp;|&nbsp; Markup = V<sub>i</sub> × 100%
                </span>
            </div>
        </div>

        <!-- Tabel Perkiraan Harga Jual -->
        <hr class="page-divider">
        <h4 style="color: var(--teks-utama); margin-bottom: 14px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-trophy-fill" style="color:var(--kuning-utama);"></i>
            Tabel Perkiraan Harga Jual — Diurutkan Berdasarkan Ranking SAW
        </h4>

        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th style="width:60px;">Ranking</th>
                        <th>Kode</th>
                        <th>Nama Produk / Alternatif</th>
                        <th>HPP (Rp)</th>
                        <th>Nilai V<sub>i</sub></th>
                        <th>Markup (%)</th>
                        <th style="background: var(--merah-utama); color:#fff;">Perkiraan Harga Jual (Rp)</th>
                        <th>Keuntungan / Unit (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (count($hasil) == 0) {
                    echo "<tr><td colspan='9' style='padding:30px; color:var(--teks-muted);'>Belum ada data. Pastikan alternatif, kriteria, bobot, dan penilaian sudah diisi.</td></tr>";
                }
                foreach ($hasil as $h):
                    $rank = $h['ranking'];
                    $rowBg = ($rank == 1) ? "background: var(--merah-bg);" : "";
                ?>
                <tr style="<?= $rowBg ?>">
                    <td>
                        <?php if ($rank == 1): ?>
                            <span style="background:var(--kuning-utama); color:#fff; padding:3px 10px; border-radius:20px; font-weight:700; font-size:13px;">
                                🏆 #1
                            </span>
                        <?php elseif ($rank <= 3): ?>
                            <span style="background:var(--merah-utama); color:#fff; padding:3px 10px; border-radius:20px; font-weight:700; font-size:13px;">
                                #<?= $rank ?>
                            </span>
                        <?php else: ?>
                            <b><?= $rank ?></b>
                        <?php endif; ?>
                    </td>
                    <td><b><?= htmlspecialchars($h['kode']) ?></b></td>
                    <td style="text-align:left; padding-left:16px;">
                        <strong><?= htmlspecialchars($h['nama_produk']) ?></strong><br>
                        <small style="color:var(--teks-muted);"><?= htmlspecialchars($h['deskripsi'] ?? '') ?></small>
                    </td>
                    <td><b>Rp <?= number_format($h['hpp'], 0, ',', '.') ?></b></td>
                    <td><b><?= number_format($h['vi'], 4) ?></b></td>
                    <td>
                        <span style="background:var(--kuning-muda); color:var(--kuning-gelap); padding:2px 8px; border-radius:12px; font-size:13px; font-weight:600;">
                            <?= number_format($h['markup_pct'], 2) ?>%
                        </span>
                    </td>
                    <td style="<?= ($rank == 1) ? 'color:var(--merah-utama); font-weight:800; font-size:15px;' : 'font-weight:700;' ?>">
                        Rp <?= number_format($h['harga_jual'], 0, ',', '.') ?>
                    </td>
                    <td style="color: var(--merah-muda); font-weight:600;">
                        + Rp <?= number_format($h['keuntungan'], 0, ',', '.') ?>
                    </td>
                    <td>
                        <?php if ($rank == 1): ?>
                            <span class="badge-rekomendasi">
                                <i class="bi bi-star-fill" style="color:var(--kuning-utama);"></i> Rekomendasi Utama
                            </span>
                        <?php elseif ($rank <= 3): ?>
                            <span style="color:var(--merah-utama); font-weight:600; font-size:12px;">
                                <i class="bi bi-check-circle-fill"></i> Direkomendasikan
                            </span>
                        <?php else: ?>
                            <span style="color:var(--teks-muted); font-size:12px;">Alternatif Lain</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Kesimpulan -->
        <?php if (count($hasil) > 0):
            $terbaik = array_values(array_filter($hasil, fn($h) => $h['ranking'] == 1))[0] ?? null;
        ?>
        <?php if ($terbaik): ?>
        <div style="margin-top:28px; background: var(--merah-bg); border-left:5px solid var(--merah-utama); padding:20px 24px; border-radius:var(--radius-sm); line-height:1.9;">
            <strong style="font-size:15px; display:block; margin-bottom:6px; color:var(--merah-utama);">
                <i class="bi bi-chat-quote-fill"></i> Kesimpulan Perkiraan Harga Jual:
            </strong>
            <p style="margin:0; color:var(--teks-utama); font-size:13.5px;">
                Berdasarkan hasil perhitungan metode <strong>Simple Additive Weighting (SAW)</strong>,
                produk <strong><?= htmlspecialchars($terbaik['nama_produk']) ?></strong>
                (<?= htmlspecialchars($terbaik['kode']) ?>) mendapatkan nilai preferensi tertinggi
                sebesar <strong><?= number_format($terbaik['vi'], 4) ?></strong>
                dengan markup <strong><?= number_format($terbaik['markup_pct'], 2) ?>%</strong> di atas HPP.
                <br>
                Perkiraan harga jual yang direkomendasikan adalah
                <strong style="color:var(--merah-utama); font-size:15px;">
                    Rp <?= number_format($terbaik['harga_jual'], 0, ',', '.') ?>
                </strong>
                dengan keuntungan per unit sebesar
                <strong>Rp <?= number_format($terbaik['keuntungan'], 0, ',', '.') ?></strong>
                (HPP: Rp <?= number_format($terbaik['hpp'], 0, ',', '.') ?>).
            </p>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <!-- Catatan Metode -->
        <div style="margin-top:20px; padding:14px 18px; background:var(--bg-section); border-radius:var(--radius-sm); font-size:12.5px; color:var(--teks-muted); line-height:1.8; border:1px solid var(--border);">
            <i class="bi bi-lightbulb-fill" style="color:var(--kuning-utama);"></i>
            <strong>Catatan Metode:</strong>
            Perkiraan harga jual dihitung dengan rumus <code>Harga Jual = HPP × (1 + V<sub>i</sub>)</code>,
            dimana V<sub>i</sub> merupakan nilai preferensi akhir SAW yang mencerminkan skor komposit
            dari seluruh kriteria (biaya produksi, biaya operasional, biaya promosi, profit yang diinginkan,
            dan tingkat permintaan). Semakin tinggi V<sub>i</sub>, semakin besar markup yang dihasilkan
            sehingga harga jual lebih optimal secara multi-kriteria.
        </div>

    </div>
</div>

<?php include "../layout/footer.php"; ?>
