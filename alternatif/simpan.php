<?php
session_start();
include "../config/koneksi.php";

$nama_alternatif = mysqli_real_escape_string($conn, $_POST['nama_alternatif']);
$deskripsi       = mysqli_real_escape_string($conn, $_POST['deskripsi']);

$insert = mysqli_query($conn, "
    INSERT INTO alternatif (nama_alternatif, deskripsi)
    VALUES ('$nama_alternatif', '$deskripsi')
");

if ($insert) {
    $id_baru = mysqli_insert_id($conn);

    $q = mysqli_query($conn, "
        SELECT MAX(CAST(SUBSTRING(kode_alternatif, 2) AS UNSIGNED)) AS max_kode
        FROM alternatif
    ");
    $d = mysqli_fetch_assoc($q);
    $next = (int)$d['max_kode'];

    $kode_baru = 'A' . ($next);

    mysqli_query($conn, "
        UPDATE alternatif
        SET kode_alternatif = '$kode_baru'
        WHERE id_alternatif = $id_baru
    ");

    header("Location: index.php");
    exit;
} else {
    echo "Gagal menyimpan data alternatif.";
}
?>