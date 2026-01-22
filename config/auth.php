<?php
// untuk memastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// jika belum login
if (!isset($_SESSION['username'])) {
    header("Location: /UJIKOM61_LARASWIDYATRIUTAMI/login.php");
    exit();
}
?>
