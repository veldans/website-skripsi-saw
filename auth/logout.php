<?php
session_start();
// Menghapus semua variabel sesi
$_SESSION = array();

// Menghancurkan sesi
session_destroy();

// Mengarahkan kembali ke halaman login awal (sesuaikan path jika halaman login berada di folder lain atau di root)
header("Location: ../index.php");
exit();
?>