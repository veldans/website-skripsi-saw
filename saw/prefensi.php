<?php

require_once "fungsi_saw.php";

/*
|--------------------------------------------------------------------------
| PERHITUNGAN NILAI PREFERENSI (Vi)
| Rumus :
| Vi = Σ (Wj × Rij)
|--------------------------------------------------------------------------
*/

$preferensi = [];

foreach ($alternatif as $idAlternatif => $alt) {

    $total = 0;

    $detail = [];

    $rumus = [];

    foreach ($kriteria as $idKriteria => $krit) {

        $bobot = (float)$krit['bobot'];

        $normal = (float)$normalisasi[$idAlternatif][$idKriteria];

        $hasil = $bobot * $normal;

        $detail[$idKriteria] = [

            'kode_kriteria' => $krit['kode'],

            'nama_kriteria' => $krit['nama'],

            'bobot' => $bobot,

            'normalisasi' => $normal,

            'hasil' => $hasil

        ];

        $rumus[] =
            "(" .
            formatAngka($bobot) .
            " × " .
            formatAngka($normal) .
            ")";

        $total += $hasil;
    }

    $preferensi[$idAlternatif] = [

        'id_alternatif' => $idAlternatif,

        'kode_alternatif' => $alt['kode'],

        'nama_alternatif' => $alt['nama'],

        'produk' => $alt['nama_produk'],

        'detail' => $detail,

        'rumus' => implode(" + ", $rumus),

        'nilai' => $total,

        'nilai_format' => formatAngka($total)

    ];

}