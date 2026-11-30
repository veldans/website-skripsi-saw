<?php
session_start();
include "../config/koneksi.php";

$id = (int)$_GET['id'];

mysqli_query($conn,"
DELETE FROM alternatif
WHERE id_alternatif='$id'
");

header("Location:index.php");
exit;
?>