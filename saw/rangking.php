<?php

require_once "prefensi.php";

/*
|--------------------------------------------------------------------------
| RANKING METODE SAW
|--------------------------------------------------------------------------
*/

$ranking = array_values($preferensi);

usort($ranking, function ($a, $b) {

    if ($a['nilai'] == $b['nilai']) {
        return 0;
    }

    return ($a['nilai'] < $b['nilai']) ? 1 : -1;

});

/*
|--------------------------------------------------------------------------
| PENOMORAN RANKING
|--------------------------------------------------------------------------
*/

foreach ($ranking as $index => &$row) {

    $row['ranking'] = $index + 1;

    $row['status'] = ($index == 0)
        ? "Terbaik"
        : "-";

    $row['badge'] = ($index == 0)
        ? "success"
        : "secondary";

}

unset($row);

/*
|--------------------------------------------------------------------------
| ALTERNATIF TERBAIK
|--------------------------------------------------------------------------
*/

$alternatifTerbaik = null;

if (count($ranking) > 0) {

    $alternatifTerbaik = $ranking[0];

}

/*
|--------------------------------------------------------------------------
| KESIMPULAN
|--------------------------------------------------------------------------
*/

$kesimpulan = "";

if ($alternatifTerbaik != null) {

    $kesimpulan =
        "Berdasarkan hasil perhitungan menggunakan metode Simple Additive Weighting (SAW), "
        . "alternatif "
        . $alternatifTerbaik['kode_alternatif']
        . " - "
        . $alternatifTerbaik['nama_alternatif']
        . " memperoleh nilai preferensi tertinggi sebesar "
        . formatAngka($alternatifTerbaik['nilai'])
        . ". "
        . "Dengan demikian alternatif tersebut menjadi rekomendasi harga jual terbaik berdasarkan seluruh kriteria yang digunakan.";

}