<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../auth/login.php"); exit; }

include "../config/koneksi.php";
require_once "rangking.php";

include "../layout/header.php";
include "../layout/sidebar.php";
?>

<div class="content">
    <div class="topbar">
        <div>
            ##### <i class="bi bi-file-earmark-text-fill"></i> Laporan Perhitungan SAW
            <small>Rincian langkah demi langkah metode Simple Additive Weighting seluruh alternatif</small>
        </div>
    </div>

    <div class="page-card">
        <div class="judul" style="font-size:24px; font-weight:700; color:var(--teks-utama);">Laporan Perhitungan Metode SAW</div>
        <div class="subjudul" style="color:var(--teks-muted); margin-bottom:20px;">Perhitungan Simple Additive Weighting (SAW) untuk seluruh alternatif harga jual.</div>

        <hr class="page-divider">

        <!-- 1. Data Kriteria dan Bobot -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-1-circle-fill" style="color:var(--merah-utama);"></i> 1. Data Kriteria dan Bobot
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($kriteria as $krit){ ?>
                <tr>
                    <td><b><?= htmlspecialchars($krit['kode']); ?></b></td>
                    <td style="text-align:left; padding-left:16px;"><?= htmlspecialchars($krit['nama']); ?></td>
                    <td>
                        <?php if($krit['atribut']=="benefit"): ?>
                            <span class='badge-benefit'>Benefit</span>
                        <?php else: ?>
                            <span class='badge-cost'>Cost</span>
                        <?php endif; ?>
                    </td>
                    <td><b><?= number_format($krit['bobot'], 4); ?></b></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- 2. Matriks Keputusan (X) -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; margin-top:25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-2-circle-fill" style="color:var(--merah-utama);"></i> 2. Matriks Keputusan (X)
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Alternatif</th>
                        <?php foreach($kriteria as $krit){ ?>
                        <th><?= htmlspecialchars($krit['kode']); ?><br><small style="font-weight:normal; opacity:0.85;">(<?= htmlspecialchars($krit['nama']); ?>)</small></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($alternatif as $idAlternatif => $alt){ ?>
                <tr>
                    <td><b><?= htmlspecialchars($alt['kode']); ?></b></td>
                    <td style="text-align:left; padding-left:16px;">
                        <strong><?= htmlspecialchars($alt['nama']); ?></strong><br>
                        <small style="color:var(--teks-muted);"><?= htmlspecialchars($alt['deskripsi']); ?></small>
                    </td>
                    <?php foreach($kriteria as $idKriteria => $krit){ ?>
                    <td><?= $matriks[$idAlternatif][$idKriteria]; ?></td>
                    <?php } ?>
                </tr>
                <?php } ?>
                <?php if (count($alternatif) == 0): ?>
                    <tr><td colspan="<?= (2 + count($kriteria)); ?>" style="padding:20px; color:var(--teks-muted);">Belum ada data alternatif.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 3. Nilai Maksimum dan Minimum -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; margin-top:25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-3-circle-fill" style="color:var(--merah-utama);"></i> 3. Nilai Maksimum dan Minimum
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th>Atribut</th>
                        <th>Nilai Minimum</th>
                        <th>Nilai Maksimum</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($kriteria as $idKriteria => $krit){ ?>
                <tr>
                    <td><b><?= htmlspecialchars($krit['kode']); ?></b></td>
                    <td>
                        <?php if($krit['atribut']=="benefit"): ?>
                            <span class='badge-benefit'>Benefit</span>
                        <?php else: ?>
                            <span class='badge-cost'>Cost</span>
                        <?php endif; ?>
                    </td>
                    <td><?= formatAngka($nilaiMin[$idKriteria]); ?></td>
                    <td><?= formatAngka($nilaiMax[$idKriteria]); ?></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- 4. Matriks Normalisasi (R) -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; margin-top:25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-4-circle-fill" style="color:var(--merah-utama);"></i> 4. Matriks Normalisasi (R)
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Alternatif</th>
                        <?php foreach($kriteria as $krit){ ?>
                        <th><?= htmlspecialchars($krit['kode']); ?><br><small style="font-weight:normal; opacity:0.85;">(<?= htmlspecialchars($krit['nama']); ?>)</small></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($alternatif as $idAlternatif => $alt){ ?>
                <tr>
                    <td><b><?= htmlspecialchars($alt['kode']); ?></b></td>
                    <td style="text-align:left; padding-left:16px;">
                        <strong><?= htmlspecialchars($alt['nama']); ?></strong><br>
                        <small style="color:var(--teks-muted);"><?= htmlspecialchars($alt['deskripsi']); ?></small>
                    </td>
                    <?php foreach($kriteria as $idKriteria => $krit){ ?>
                    <td><?= formatAngka($normalisasi[$idAlternatif][$idKriteria]); ?></td>
                    <?php } ?>
                </tr>
                <?php } ?>
                <?php if (count($alternatif) == 0): ?>
                    <tr><td colspan="<?= (2 + count($kriteria)); ?>" style="padding:20px; color:var(--teks-muted);">Belum ada data normalisasi.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 5. Perhitungan Nilai Preferensi (Vi) -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; margin-top:25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-5-circle-fill" style="color:var(--merah-utama);"></i> 5. Perhitungan Nilai Preferensi (Vi)
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th style="width:80px;">Kode</th>
                        <th>Alternatif</th>
                        <th>Perhitungan</th>
                        <th style="width:140px;">Nilai Vi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($ranking as $row){ ?>
                <tr>
                    <td><b><?= htmlspecialchars($row['kode_alternatif']); ?></b></td>
                    <td style="text-align:left; padding-left:16px;">
                        <strong><?= htmlspecialchars($row['nama_alternatif']); ?></strong><br>
                        <small style="color:var(--teks-muted);"><?= htmlspecialchars($row['deskripsi'] ?? '-'); ?></small>
                    </td>
                    <td style="text-align:left; padding-left:16px; font-size:13px; font-family:monospace;"><?= htmlspecialchars($row['rumus']); ?></td>
                    <td><strong><?= $row['nilai_format']; ?></strong></td>
                </tr>
                <?php } ?>
                <?php if (count($ranking) == 0): ?>
                    <tr><td colspan="4" style="padding:20px; color:var(--teks-muted);">Belum ada data preferensi.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 6. Tabel Ranking & Kesimpulan -->
        <h4 style="color:var(--teks-utama); margin-bottom:12px; margin-top:25px; display:flex; align-items:center; gap:8px;">
            <i class="bi bi-trophy-fill" style="color:var(--kuning-utama);"></i> 6. Perangkingan Akhir & Kesimpulan
        </h4>
        <div style="overflow-x:auto;">
            <table class="table-saw">
                <thead>
                    <tr>
                        <th style="width:70px;">Ranking</th>
                        <th>Kode</th>
                        <th>Alternatif</th>
                        <th>Deskripsi</th>
                        <th style="width:140px;">Nilai Preferensi</th>
                        <th style="width:160px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($ranking as $row){ ?>
                <tr>
                    <td><b><?= $row['ranking']; ?></b></td>
                    <td><?= htmlspecialchars($row['kode_alternatif']); ?></td>
                    <td style="text-align:left; padding-left:16px;"><?= htmlspecialchars($row['nama_alternatif']); ?></td>
                    <td style="text-align:left; padding-left:16px;"><?= htmlspecialchars($row['deskripsi'] ?? '-'); ?></td>
                    <td><strong><?= $row['nilai_format']; ?></strong></td>
                    <td>
                        <?php if($row['ranking']==1): ?>
                            <span class="badge-rekomendasi"><i class="bi bi-star-fill" style="color:var(--kuning-utama);"></i> Rekomendasi Utama</span>
                        <?php else: ?>
                            <span style="color:var(--teks-muted);">Alternatif Lain</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <?php if ($kesimpulan != ""): ?>
        <div style="background:var(--merah-bg); border-left:5px solid var(--merah-utama); padding:20px; border-radius:var(--radius-sm); margin-bottom:25px; line-height:1.8; color:var(--teks-utama);">
            <strong style="font-size:15px; display:block; margin-bottom:4px; color:var(--merah-utama);"><i class="bi bi-chat-quote-fill"></i> Kesimpulan Perhitungan:</strong>
            <?= htmlspecialchars($kesimpulan); ?>
        </div>
        <?php endif; ?>

        <hr class="page-divider">
        <div style="text-align:center; color:var(--teks-muted); font-size:13px; margin-bottom: 30px;">
            Laporan ini dibuat secara otomatis menggunakan metode <strong>Simple Additive Weighting (SAW)</strong> berdasarkan data alternatif, kriteria, bobot, dan penilaian yang tersedia pada sistem.
        </div>

        <!-- TANDA TANGAN PEMILIK -->
        <div style="display: flex; justify-content: flex-end; text-align: center; margin-top: 30px;">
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

<?php include "../layout/footer.php"; ?>