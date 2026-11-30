<?php
include "../config/koneksi.php";

$id = $_GET['id'];

// Hapus relasi bobot terlebih dahulu, baru hapus kriteria-nya
mysqli_query($conn, "DELETE FROM bobot WHERE id_kriteria = '$id'");
mysqli_query($conn, "DELETE FROM kriteria WHERE id_kriteria = '$id'");

header("Location: index.php");
exit();
?>