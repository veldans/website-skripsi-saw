<?php

function formatAngka($angka, $digit = 4)
{
    return number_format((float)$angka, $digit, '.', '');
}

function normalisasiBobot($bobot)
{
    if ($bobot > 1) {
        return $bobot / 100;
    }

    return (float)$bobot;
}

function getMax($matriks, $idKriteria)
{
    $max = 0;

    foreach ($matriks as $alternatif) {

        if (!isset($alternatif[$idKriteria])) {
            continue;
        }

        if ($alternatif[$idKriteria] > $max) {
            $max = $alternatif[$idKriteria];
        }
    }

    return $max;
}

function getMin($matriks, $idKriteria)
{
    $min = null;

    foreach ($matriks as $alternatif) {

        if (!isset($alternatif[$idKriteria])) {
            continue;
        }

        if ($min === null) {
            $min = $alternatif[$idKriteria];
            continue;
        }

        if ($alternatif[$idKriteria] < $min) {
            $min = $alternatif[$idKriteria];
        }
    }

    return $min;
}

function hitungNormalisasi($nilai, $pembagi, $atribut)
{
    if ($nilai == 0 || $pembagi == 0) {
        return 0;
    }

    if (strtolower($atribut) == "benefit") {
        return $nilai / $pembagi;
    }

    return $pembagi / $nilai;
}

function hitungPreferensi($normalisasi, $kriteria)
{
    $total = 0;

    foreach ($normalisasi as $idKriteria => $nilai) {

        if (!isset($kriteria[$idKriteria])) {
            continue;
        }

        $bobot = normalisasiBobot($kriteria[$idKriteria]['bobot']);

        $total += ($nilai * $bobot);
    }

    return $total;
}

function rankingSAW(&$hasil)
{
    uasort($hasil, function ($a, $b) {

        if ($a['nilai'] == $b['nilai']) {
            return 0;
        }

        return ($a['nilai'] < $b['nilai']) ? 1 : -1;
    });

    return $hasil;
}

function aman($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function tanggal_indo($tanggal)
{
    $hari = [
        'Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa',
        'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'
    ];
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $time = strtotime($tanggal);
    $nama_hari = $hari[date('D', $time)];
    $tgl = date('d', $time);
    $bln = $bulan[(int)date('m', $time)];
    $thn = date('Y', $time);
    return $nama_hari . ' ' . $tgl . ' ' . $bln . ' ' . $thn;
}