<?php
session_start();
include "../config/koneksi.php";

$nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
$deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$hpp         = (double) $_POST['hpp'];

/*
|--------------------------------------------------------------------------
| Cari kode terakhir
|--------------------------------------------------------------------------
*/
$qKode = mysqli_query($conn,"
SELECT MAX(
CAST(REPLACE(kode_produk,'A','') AS UNSIGNED)
) AS kode_terakhir
FROM produk
");

$dKode = mysqli_fetch_assoc($qKode);

$nomorBaru = (int)$dKode['kode_terakhir'] + 1;
$kodeBaru  = "A".$nomorBaru;

/*
|--------------------------------------------------------------------------
| Simpan Produk
|--------------------------------------------------------------------------
*/
$insert = mysqli_query($conn,"
INSERT INTO produk
(
    kode_produk,
    nama_produk,
    deskripsi,
    hpp
)
VALUES
(
    '$kodeBaru',
    '$nama_produk',
    '$deskripsi',
    '$hpp'
)
");

if($insert)
{
    $id_produk = mysqli_insert_id($conn);

    /*
    |--------------------------------------------------------------------------
    | Simpan Alternatif Otomatis
    |--------------------------------------------------------------------------
    */
    mysqli_query($conn,"
    INSERT INTO alternatif
    (
        kode_alternatif,
        nama_alternatif,
        deskripsi,
        id_produk
    )
    VALUES
    (
        '$kodeBaru',
        '$nama_produk',
        '$deskripsi',
        '$id_produk'
    )
    ");

    header("Location:index.php");
    exit;
}
else
{
    echo "Gagal menyimpan produk : ".mysqli_error($conn);
}
?>