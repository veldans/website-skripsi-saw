<?php
session_start();
include "../config/koneksi.php";

$produk = mysqli_query($conn,"
SELECT *
FROM produk
ORDER BY id_produk ASC
");

while($p = mysqli_fetch_assoc($produk))
{
    $id_produk = $p['id_produk'];

    $cek = mysqli_query($conn,"
    SELECT *
    FROM alternatif
    WHERE id_produk='$id_produk'
    ");

    if(mysqli_num_rows($cek) == 0)
    {
       $kode = $p['kode_produk'];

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
            '$kode',
            '".$p['nama_produk']."',
            'Alternatif untuk ".$p['nama_produk']."',
            '$id_produk'
        )
        ");
    }
}

header("Location:index.php");
exit;
?>