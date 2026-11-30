<?php
session_start();
include "../config/koneksi.php";
require_once "helper.php";

/*
|--------------------------------------------------------------------------
| FUNGSI SAW
|--------------------------------------------------------------------------
| Tahap sesuai jurnal:
| 1. Ambil Data Kriteria + Bobot (JOIN tabel kriteria & bobot)
| 2. Ambil Data Seluruh Alternatif
| 3. Ambil Matriks Keputusan
| 4. Hitung Nilai Min & Max
| 5. Hitung Normalisasi & Preferensi
|--------------------------------------------------------------------------
*/

/* ==========================================================
   AMBIL DATA KRITERIA + BOBOT
========================================================== */

$kriteria = [];

$sqlKriteria = mysqli_query($conn, "
    SELECT
        k.id_kriteria,
        k.kode_kriteria,
        k.nama_kriteria,
        LOWER(k.atribut) AS atribut,
        b.bobot
    FROM kriteria k
    LEFT JOIN bobot b
        ON b.id_kriteria = k.id_kriteria
    ORDER BY k.kode_kriteria ASC
");

while ($row = mysqli_fetch_assoc($sqlKriteria)) {
    $val_b = floatval($row['bobot'] ?? 0);
    $kriteria[$row['id_kriteria']] = [
        'id'       => $row['id_kriteria'],
        'kode'     => $row['kode_kriteria'],
        'nama'     => $row['nama_kriteria'],
        'atribut'  => strtolower($row['atribut']),
        'bobot'    => $val_b > 1 ? $val_b / 100 : $val_b
    ];
}


/* ==========================================================
   AMBIL DATA SELURUH ALTERNATIF
========================================================== */

$alternatif = [];

$sqlAlternatif = mysqli_query($conn, "
    SELECT
        a.id_alternatif,
        a.kode_alternatif,
        a.nama_alternatif,
        a.deskripsi,
        p.id_produk,
        p.kode_produk,
        p.nama_produk,
        p.hpp
    FROM alternatif a
    LEFT JOIN produk p
        ON p.id_produk = a.id_produk
    ORDER BY CAST(SUBSTRING(a.kode_alternatif, 2) AS UNSIGNED) ASC, a.id_alternatif ASC
");

while ($row = mysqli_fetch_assoc($sqlAlternatif)) {
    $alternatif[$row['id_alternatif']] = [
        'id'          => $row['id_alternatif'],
        'kode'        => $row['kode_alternatif'],
        'nama'        => $row['nama_alternatif'],
        'deskripsi'   => $row['deskripsi'],
        'id_produk'   => $row['id_produk'] ?? 0,
        'kode_produk' => $row['kode_produk'] ?? '-',
        'nama_produk' => $row['nama_produk'] ?? '-',
        'hpp'         => $row['hpp'] ?? 0
    ];
}


/* ==========================================================
   SIAPKAN MATRIKS KEPUTUSAN
========================================================== */

$matriks = [];

foreach ($alternatif as $idAlternatif => $alt) {
    $matriks[$idAlternatif] = [];
    foreach ($kriteria as $idKriteria => $krit) {
        $matriks[$idAlternatif][$idKriteria] = 0;
    }
}

/* ==========================================================
   AMBIL DATA PENILAIAN
========================================================== */

$sqlPenilaian = mysqli_query($conn, "
    SELECT
        id_alternatif,
        id_kriteria,
        nilai
    FROM penilaian
");

while ($row = mysqli_fetch_assoc($sqlPenilaian)) {
    $idAlternatif = $row['id_alternatif'];
    $idKriteria   = $row['id_kriteria'];

    if (isset($matriks[$idAlternatif])) {
        $matriks[$idAlternatif][$idKriteria] = (float)$row['nilai'];
    }
}


/* ==========================================================
   BENTUK MATRIKS KEPUTUSAN (X)
========================================================== */

$matriksKeputusan = [];

foreach ($alternatif as $idAlternatif => $alt) {
    $matriksKeputusan[$idAlternatif] = [
        'alternatif' => $alt,
        'nilai' => []
    ];

    foreach ($kriteria as $idKriteria => $krit) {
        $matriksKeputusan[$idAlternatif]['nilai'][$idKriteria] = $matriks[$idAlternatif][$idKriteria];
    }
}


/* ==========================================================
   SIAPKAN ARRAY MAX DAN MIN
========================================================== */

$nilaiMax = [];
$nilaiMin = [];

foreach ($kriteria as $idKriteria => $krit) {
    $nilaiMax[$idKriteria] = 0;
    $nilaiMin[$idKriteria] = null;
}


/* ==========================================================
   HITUNG NILAI MAX DAN MIN
========================================================== */

foreach ($kriteria as $idKriteria => $krit) {
    foreach ($matriksKeputusan as $idAlternatif => $data) {
        $nilai = $data['nilai'][$idKriteria];

        if ($nilai > $nilaiMax[$idKriteria]) {
            $nilaiMax[$idKriteria] = $nilai;
        }

        if ($nilaiMin[$idKriteria] === null) {
            $nilaiMin[$idKriteria] = $nilai;
        } elseif ($nilai < $nilaiMin[$idKriteria]) {
            $nilaiMin[$idKriteria] = $nilai;
        }
    }
    if ($nilaiMax[$idKriteria] == 0) $nilaiMax[$idKriteria] = 1;
    if ($nilaiMin[$idKriteria] === null || $nilaiMin[$idKriteria] == 0) $nilaiMin[$idKriteria] = 1;
}


/* ==========================================================
   PROSES NORMALISASI
========================================================== */

$normalisasi = [];
$detailNormalisasi = [];

foreach ($alternatif as $idAlternatif => $alt) {
    foreach ($kriteria as $idKriteria => $krit) {
        $nilai = $matriks[$idAlternatif][$idKriteria];

        if ($krit['atribut'] == "benefit") {
            $acuan = $nilaiMax[$idKriteria];
        } else {
            $acuan = $nilaiMin[$idKriteria];
        }

        $hasil = hitungNormalisasi(
            $nilai,
            $acuan,
            $krit['atribut']
        );

        $normalisasi[$idAlternatif][$idKriteria] = $hasil;

        $detailNormalisasi[$idAlternatif][$idKriteria] = [
            'nilai_asli'  => $nilai,
            'nilai_acuan' => $acuan,
            'atribut'     => $krit['atribut'],
            'rumus'       => ($krit['atribut'] == "benefit")
                ? $nilai . " / " . $acuan
                : $acuan . " / " . $nilai,
            'hasil'       => $hasil
        ];
    }
}