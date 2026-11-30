<?php

/*
|--------------------------------------------------------------------------
| NORMALISASI MATRIKS SAW
|--------------------------------------------------------------------------
| File ini dijalankan SETELAH fungsi_saw.php
| Berisi:
| - $normalisasi[$idAlternatif][$idKriteria]  = nilai normalisasi (float)
| - $detailNormalisasi[$idAlternatif][$idKriteria] = detail perhitungan
|
| Sudah dihitung di fungsi_saw.php, file ini hanya sebagai titik require
| bagi file lain yang membutuhkan hasil normalisasi tanpa seluruh chain.
|--------------------------------------------------------------------------
*/

// Pastikan fungsi_saw.php sudah di-include sebelum file ini
// Jika belum, include sekarang
if (!isset($normalisasi)) {
    require_once "fungsi_saw.php";
}
