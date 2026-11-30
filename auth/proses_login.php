<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../config/koneksi.php";

// BUG FIX: hapus duplikat session_start() dan include koneksi.php
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['login']    = true;
    $_SESSION['username'] = $data['username'];
    header("Location: ../dashboard/index.php");
    exit;
} else {
    // BUG FIX: redirect ke login dengan parameter error (bukan alert JS)
    header("Location: login.php?error=1");
    exit;
}
?>